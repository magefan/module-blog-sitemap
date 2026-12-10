<?php
/**
 * Copyright © Magefan (support@magefan.com). All rights reserved.
 * Please visit Magefan.com for license details (https://magefan.com/end-user-license-agreement).
 */

declare(strict_types=1);

namespace Magefan\BlogSitemap\Block;

use Magefan\BlogSitemap\Model\BlogSitemap;
use Magefan\BlogSitemap\Model\Config;
use Magefan\BlogSitemap\Model\ResourceModel\BlogSitemap\CollectionFactory;
use Magento\Framework\DataObject\IdentityInterface;
use Magento\Framework\View\Element\AbstractBlock;
use Magento\Framework\View\Element\Context;
use Magento\Robots\Model\Config\Value;
use Magento\Store\Model\StoreManagerInterface;

/**
 * @api
 * @since 2.0.0
 */
class Robots extends AbstractBlock implements IdentityInterface
{
    /**
     * @var CollectionFactory
     */
    private $blogsitemapCollectionFactory;

    /**
     * @var StoreManagerInterface
     */
    private $storeManager;

    /**
     * @var Config
     */
    private $config;

    /**
     * @param Context $context
     * @param CollectionFactory $blogsitemapCollectionFactory
     * @param StoreManagerInterface $storeManager
     * @param Config $config
     * @param array $data
     */
    public function __construct(
        Context $context,
        CollectionFactory $blogsitemapCollectionFactory,
        StoreManagerInterface $storeManager,
        Config $config,
        array $data = []
    ) {
        $this->blogsitemapCollectionFactory = $blogsitemapCollectionFactory;
        $this->storeManager = $storeManager;
        $this->config = $config;

        parent::__construct($context, $data);
    }

    /**
     * Prepare blogsitemap links to add to the robots.txt file
     *
     * @return string
     * @since 2.0.0
     */
    protected function _toHtml()
    {
        $website = $this->storeManager->getWebsite();

        $storeIds = [];
        foreach ($website->getStoreIds() as $storeId) {
            if ($this->config->isSubmissionRobotsEnabled($storeId)) {
                $storeIds[] = (int)$storeId;
            }
        }

        $links = $storeIds ? $this->getBlogsitemapLinks($storeIds) : [];

        return $links ? implode(PHP_EOL, $links) . PHP_EOL : '';
    }

    /**
     * Retrieve blogsitemap links for given stores
     *
     * @param int[] $storeIds
     * @return array
     * @since 2.0.0
     */
    protected function getBlogsitemapLinks(array $storeIds): array
    {
        $collection = $this->blogsitemapCollectionFactory->create();
        $collection->addStoreFilter($storeIds);

        $blogsitemapLinks = [];
        /** @var BlogSitemap $blogsitemap */
        foreach ($collection as $blogsitemap) {
            $blogsitemapUrl = $blogsitemap->getBlogsitemapUrl(
                (string)$blogsitemap->getBlogsitemapPath(),
                (string)$blogsitemap->getBlogsitemapFilename()
            );
            $blogsitemapLinks[$blogsitemapUrl] = 'Sitemap: ' . $blogsitemapUrl;
        }

        return $blogsitemapLinks;
    }

    /**
     * Get unique page cache identities
     *
     * @return array
     * @since 2.0.0
     */
    public function getIdentities()
    {
        return [
            Value::CACHE_TAG . '_' . $this->storeManager->getDefaultStoreView()->getId(),
        ];
    }
}
