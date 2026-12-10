<?php
/**
 * Copyright © Magefan (support@magefan.com). All rights reserved.
 * Please visit Magefan.com for license details (https://magefan.com/end-user-license-agreement).
 */

declare(strict_types=1);

namespace Magefan\BlogSitemap\Model\ItemProvider;

use Magefan\Blog\Model\Url;
use Magefan\BlogSitemap\Model\BlogSitemapItemInterfaceFactory;
use Magefan\BlogSitemap\Model\Config;

class BlogIndex implements ItemProviderInterface
{
    /**
     * @var BlogSitemapItemInterfaceFactory
     */
    private $itemFactory;

    /**
     * @var ConfigReaderInterface
     */
    private $configReader;

    /**
     * @var Url
     */
    private $blogUrl;

    /**
     * @var Config
     */
    private $config;

    /**
     * @param ConfigReaderInterface $configReader
     * @param BlogSitemapItemInterfaceFactory $itemFactory
     * @param Url $blogUrl
     * @param Config $config
     */
    public function __construct(
        ConfigReaderInterface $configReader,
        BlogSitemapItemInterfaceFactory $itemFactory,
        Url $blogUrl,
        Config $config
    ) {
        $this->itemFactory = $itemFactory;
        $this->configReader = $configReader;
        $this->blogUrl = $blogUrl;
        $this->config = $config;
    }

    /**
     * @inheritdoc
     */
    public function getItems($storeId)
    {
        if (!$this->configReader->isEnabled($storeId)) {
            return [];
        }

        $url = (string)$this->blogUrl->getBasePath();

        if (!$this->config->isBlogAdvancedPermalinkEnabled($storeId)
            && !$this->config->isBlogRedirectToNoSlash($storeId)
        ) {
            $url = trim($url, '/') . '/';
        }

        return [
            $this->itemFactory->create([
                'url' => $url,
                'priority' => $this->configReader->getPriority($storeId),
                'changeFrequency' => $this->configReader->getChangeFrequency($storeId),
            ])
        ];
    }
}
