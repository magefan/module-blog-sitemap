<?php
/**
 * Copyright © Magefan (support@magefan.com). All rights reserved.
 * Please visit Magefan.com for license details (https://magefan.com/end-user-license-agreement).
 */

declare(strict_types=1);

namespace Magefan\BlogSitemap\Controller\Adminhtml\BlogSitemap;

use Magefan\BlogSitemap\Controller\Adminhtml\BlogSitemap;
use Magefan\BlogSitemap\Model\BlogSitemapFile;
use Magefan\BlogSitemap\Model\BlogSitemapRepository;
use Magefan\BlogSitemap\Model\Config;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Api\SearchCriteriaBuilder;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Message\MessageInterface;
use Magento\Framework\Registry;
use Magento\Framework\Validator\StringLength;
use Magento\MediaStorage\Model\File\Validator\AvailablePath;
use Magento\Ui\Component\MassAction\Filter;

class Save extends BlogSitemap implements HttpPostActionInterface
{
    /**
     * Maximum length of blogsitemap filename
     */
    public const MAX_FILENAME_LENGTH = 32;

    /**
     * @var StringLength
     */
    private $stringValidator;

    /**
     * @var AvailablePath
     */
    private $pathValidator;

    /**
     * @var Config
     */
    private $config;

    /**
     * @var BlogSitemapFile
     */
    private $blogSitemapFile;

    /**
     * @var string|null
     */
    private $previousPath;

    /**
     * @var string|null
     */
    private $previousFilename;

    /**
     * @param Context $context
     * @param DataPersistorInterface $dataPersistor
     * @param Registry $registry
     * @param Filter $filter
     * @param SearchCriteriaBuilder $searchCriteriaBuilder
     * @param BlogSitemapRepository $repository
     * @param StringLength $stringValidator
     * @param AvailablePath $pathValidator
     * @param Config $config
     * @param BlogSitemapFile $blogSitemapFile
     */
    public function __construct(
        Context $context,
        DataPersistorInterface $dataPersistor,
        Registry $registry,
        Filter $filter,
        SearchCriteriaBuilder $searchCriteriaBuilder,
        BlogSitemapRepository $repository,
        StringLength $stringValidator,
        AvailablePath $pathValidator,
        Config $config,
        BlogSitemapFile $blogSitemapFile
    ) {
        $this->stringValidator = $stringValidator;
        $this->pathValidator = $pathValidator;
        $this->config = $config;
        $this->blogSitemapFile = $blogSitemapFile;
        parent::__construct($context, $dataPersistor, $registry, $filter, $searchCriteriaBuilder, $repository);
    }

    /**
     * Save blog sitemap and forward to generation when "Save & Generate" is used
     *
     * @return \Magento\Framework\Controller\ResultInterface
     */
    protected function saveAction()
    {
        $result = parent::saveAction();

        $request = $this->getRequest();
        if ($request->getParam('generate')
            && $this->model
            && $this->model->getId()
            && !$this->messageManager->getMessages()->getCountByType(MessageInterface::TYPE_ERROR)
        ) {
            $request->setParam(static::ID_KEY, $this->model->getId());
            return $this->resultFactory->create(ResultFactory::TYPE_FORWARD)->forward('generate');
        }

        return $result;
    }

    /**
     * Validate filename and path
     *
     * @param \Magefan\BlogSitemap\Model\BlogSitemap $model
     * @param \Magento\Framework\App\RequestInterface $request
     * @return void
     * @throws LocalizedException
     */
    protected function beforeSave($model, $request)
    {
        $filename = (string)$model->getBlogsitemapFilename();
        $path = (string)$model->getBlogsitemapPath();

        if ($filename !== '' && $path !== '') {
            $filePath = rtrim('/' . ltrim($path, '/'), '\\/') . '/' . $filename;
            $this->pathValidator->setPaths($this->config->getValidPaths());
            if (!$this->pathValidator->isValid($filePath)) {
                throw new LocalizedException(__('%1', implode("\n", $this->pathValidator->getMessages())));
            }

            $this->stringValidator->setMax(self::MAX_FILENAME_LENGTH);
            if (!$this->stringValidator->isValid(rtrim($filename))) {
                throw new LocalizedException(__('%1', implode("\n", $this->stringValidator->getMessages())));
            }
        }

        $this->previousPath = $model->getOrigData('blogsitemap_path');
        $this->previousFilename = $model->getOrigData('blogsitemap_filename');
    }

    /**
     * Remove file generated for the previous filename and path
     *
     * @param \Magefan\BlogSitemap\Model\BlogSitemap $model
     * @param \Magento\Framework\App\RequestInterface $request
     * @return void
     */
    protected function afterSave($model, $request)
    {
        if (!$this->previousFilename) {
            return;
        }

        try {
            $this->blogSitemapFile->delete($this->previousPath, $this->previousFilename);
        } catch (\Exception $e) {
            $this->messageManager->addWarningMessage(
                __('The previous blog sitemap file could not be deleted: %1', $e->getMessage())
            );
        }
    }
}
