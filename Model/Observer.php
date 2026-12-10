<?php
/**
 * Copyright © Magefan (support@magefan.com). All rights reserved.
 * Please visit Magefan.com for license details (https://magefan.com/end-user-license-agreement).
 */

declare(strict_types=1);

namespace Magefan\BlogSitemap\Model;

use Magefan\BlogSitemap\Model\EmailNotification as BlogSitemapEmail;
use Magefan\BlogSitemap\Model\ResourceModel\BlogSitemap\CollectionFactory;
use Magento\Framework\App\Area;
use Magento\Store\Model\App\Emulation;

class Observer
{
    /**
     * Enable/disable configuration
     */
    public const XML_PATH_GENERATION_ENABLED = Config::XML_PATH_GENERATION_ENABLED;

    /**
     * Error email template configuration
     */
    public const XML_PATH_ERROR_TEMPLATE = Config::XML_PATH_ERROR_TEMPLATE;

    /**
     * Error email identity configuration
     */
    public const XML_PATH_ERROR_IDENTITY = Config::XML_PATH_ERROR_IDENTITY;

    /**
     * 'Send error emails to' configuration
     */
    public const XML_PATH_ERROR_RECIPIENT = Config::XML_PATH_ERROR_RECIPIENT;

    /**
     * @var Config
     */
    private $config;

    /**
     * @var CollectionFactory
     */
    private $collectionFactory;

    /**
     * @var BlogSitemapEmail
     */
    private $emailNotification;

    /**
     * @var Emulation
     */
    private $appEmulation;

    /**
     * @var BlogSitemapRepository
     */
    private $blogSitemapRepository;

    /**
     * @param Config $config
     * @param CollectionFactory $collectionFactory
     * @param BlogSitemapEmail $emailNotification
     * @param Emulation $appEmulation
     * @param BlogSitemapRepository $blogSitemapRepository
     */
    public function __construct(
        Config $config,
        CollectionFactory $collectionFactory,
        BlogSitemapEmail $emailNotification,
        Emulation $appEmulation,
        BlogSitemapRepository $blogSitemapRepository
    ) {
        $this->config = $config;
        $this->collectionFactory = $collectionFactory;
        $this->emailNotification = $emailNotification;
        $this->appEmulation = $appEmulation;
        $this->blogSitemapRepository = $blogSitemapRepository;
    }

    /**
     * Generate blogsitemaps
     *
     * @return void
     */
    public function scheduledGenerateBlogSitemaps(): void
    {
        if (!$this->config->isGenerationEnabled()) {
            return;
        }

        $errors = [];
        /** @var \Magefan\BlogSitemap\Model\ResourceModel\BlogSitemap\Collection $collection */
        $collection = $this->collectionFactory->create();
        /** @var \Magefan\BlogSitemap\Model\BlogSitemap $blogsitemap */
        foreach ($collection as $blogsitemap) {
            $storeId = (int)$blogsitemap->getStoreId();
            if (!$this->config->isEnabled($storeId)) {
                continue;
            }

            try {
                $this->appEmulation->startEnvironmentEmulation($storeId, Area::AREA_FRONTEND, true);
                try {
                    $blogsitemap->generateXml();
                } finally {
                    $this->appEmulation->stopEnvironmentEmulation();
                }
                $this->blogSitemapRepository->save($blogsitemap);
            } catch (\Exception $e) {
                $errors[] = $e->getMessage();
            }
        }

        if ($errors && $this->config->getErrorEmailRecipient()) {
            $this->emailNotification->sendErrors($errors);
        }
    }
}
