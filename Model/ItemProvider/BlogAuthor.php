<?php
/**
 * Copyright © Magefan (support@magefan.com). All rights reserved.
 * Please visit Magefan.com for license details (https://magefan.com/end-user-license-agreement).
 */

declare(strict_types=1);

namespace Magefan\BlogSitemap\Model\ItemProvider;

use Magefan\Blog\Api\AuthorCollectionInterfaceFactory as CollectionFactory;
use Magefan\BlogSitemap\Model\BlogSitemapItemInterfaceFactory;
use Magento\Framework\Module\Manager;

class BlogAuthor implements ItemProviderInterface
{
    /**
     * Category factory
     *
     * @var CollectionFactory
     */
    private $authorFactory;

    /**
     * Sitemap item factory
     *
     * @var BlogSitemapItemInterfaceFactory
     */
    private $itemFactory;

    /**
     * Config reader
     *
     * @var ConfigReaderInterface
     */
    private $configReader;

    /**
     * @var Manager
     */
    private $moduleManager;

    /**
     * BlogAuthor constructor.
     *
     * @param ConfigReaderInterface $configReader
     * @param CollectionFactory $authorFactory
     * @param BlogSitemapItemInterfaceFactory $itemFactory
     * @param Manager $moduleManager
     */
    public function __construct(
        ConfigReaderInterface $configReader,
        CollectionFactory $authorFactory,
        BlogSitemapItemInterfaceFactory $itemFactory,
        Manager $moduleManager
    ) {
        $this->authorFactory = $authorFactory;
        $this->itemFactory = $itemFactory;
        $this->configReader = $configReader;
        $this->moduleManager = $moduleManager;
    }

    /**
     * {@inheritdoc}
     * @return mixed[]
     */
    public function getItems($storeId): array
    {
        if (!$this->configReader->isEnabled($storeId)) {
            return [];
        }

        if ($this->moduleManager->isEnabled('Magefan_BlogAuthor')) {
            $collection = $this->authorFactory->create()
                ->addStoreFilter($storeId)
                ->addActiveFilter()
                ->getItems();
        } else {
            $collection = $this->authorFactory->create()
                ->addFieldToFilter('is_active', 1)
                ->getItems();
        }

        $items = array_map(function ($item) use ($storeId) {
            return $this->itemFactory->create([
                'url' => $item->getUrl(),
                'updatedAt' => $item->getUpdatedAt(),
                'images' => $item->getImages(),
                'priority' => $this->configReader->getPriority($storeId),
                'changeFrequency' => $this->configReader->getChangeFrequency($storeId),
            ]);
        }, $collection);

        return $items;
    }
}
