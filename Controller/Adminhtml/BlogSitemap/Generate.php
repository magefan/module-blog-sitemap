<?php
/**
 * Copyright © Magefan (support@magefan.com). All rights reserved.
 * Please visit Magefan.com for license details (https://magefan.com/end-user-license-agreement).
 */

declare(strict_types=1);

namespace Magefan\BlogSitemap\Controller\Adminhtml\BlogSitemap;

use Magefan\BlogSitemap\Controller\Adminhtml\BlogSitemap;
use Magefan\BlogSitemap\Model\BlogSitemapRepository;
use Magefan\BlogSitemap\Model\Config;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Api\SearchCriteriaBuilder;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\Area;
use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Registry;
use Magento\Store\Model\App\Emulation;
use Magento\Ui\Component\MassAction\Filter;

class Generate extends BlogSitemap implements HttpPostActionInterface
{
    /**
     * @var Emulation
     */
    private $appEmulation;

    /**
     * @var Config
     */
    private $config;

    /**
     * @param Context $context
     * @param DataPersistorInterface $dataPersistor
     * @param Registry $registry
     * @param Filter $filter
     * @param SearchCriteriaBuilder $searchCriteriaBuilder
     * @param BlogSitemapRepository $repository
     * @param Emulation $appEmulation
     * @param Config $config
     */
    public function __construct(
        Context $context,
        DataPersistorInterface $dataPersistor,
        Registry $registry,
        Filter $filter,
        SearchCriteriaBuilder $searchCriteriaBuilder,
        BlogSitemapRepository $repository,
        Emulation $appEmulation,
        Config $config
    ) {
        $this->appEmulation = $appEmulation;
        $this->config = $config;
        parent::__construct($context, $dataPersistor, $registry, $filter, $searchCriteriaBuilder, $repository);
    }

    /**
     * Generate blog sitemap file
     *
     * @return \Magento\Framework\Controller\ResultInterface
     */
    protected function generateAction()
    {
        $resultRedirect = $this->resultRedirectFactory->create()->setPath('*/*');
        try {
            /** @var \Magefan\BlogSitemap\Model\BlogSitemap $blogSitemap */
            $blogSitemap = $this->getModel();
            if (!$blogSitemap->getId()) {
                $this->messageManager->addErrorMessage(__('We can\'t find a blogsitemap to generate.'));
                return $resultRedirect;
            }

            $storeId = (int)$blogSitemap->getStoreId();
            if (!$this->config->isEnabled($storeId)) {
                throw new LocalizedException(
                    __('Blog Sitemap extension is disabled. Please enable it in the configuration.')
                );
            }

            $this->appEmulation->startEnvironmentEmulation($storeId, Area::AREA_FRONTEND, true);
            try {
                $blogSitemap->generateXml();
            } finally {
                $this->appEmulation->stopEnvironmentEmulation();
            }
            $this->getRepository()->save($blogSitemap);

            $this->messageManager->addSuccessMessage(
                __('The blogsitemap "%1" has been generated.', $blogSitemap->getBlogsitemapFilename())
            );
        } catch (NoSuchEntityException $e) {
            $this->messageManager->addErrorMessage(__('We can\'t find a blogsitemap to generate.'));
        } catch (LocalizedException $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
        } catch (\Exception $e) {
            $this->messageManager->addExceptionMessage($e, __('We can\'t generate the blogsitemap right now.'));
        }

        return $resultRedirect;
    }
}
