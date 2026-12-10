<?php
/**
 * Copyright © Magefan (support@magefan.com). All rights reserved.
 * Please visit Magefan.com for license details (https://magefan.com/end-user-license-agreement).
 */

declare(strict_types=1);

namespace Magefan\BlogSitemap\Model\ItemProvider;

use Magefan\BlogSitemap\Model\Config;

class BlogAuthorConfigReader implements ConfigReaderInterface
{
    /**
     * Item type config group
     */
    public const ITEM_TYPE = 'author';

    /**
     * Change frequency config path
     */
    public const XML_PATH_CHANGE_FREQUENCY = 'blogsitemap/author/changefreq';

    /**
     * Priority config path
     */
    public const XML_PATH_PRIORITY = 'blogsitemap/author/priority';

    /**
     * Enabled config path
     */
    public const XML_PATH_IS_ENABLED = 'blogsitemap/author/enabled';

    /**
     * @var Config
     */
    private $config;

    /**
     * @param Config $config
     */
    public function __construct(Config $config)
    {
        $this->config = $config;
    }

    /**
     * @inheritdoc
     */
    public function getPriority($storeId): string
    {
        return $this->config->getItemTypePriority(self::ITEM_TYPE, $storeId);
    }

    /**
     * @inheritdoc
     */
    public function getChangeFrequency($storeId): string
    {
        return $this->config->getItemTypeChangeFrequency(self::ITEM_TYPE, $storeId);
    }

    /**
     * @inheritdoc
     */
    public function isEnabled($storeId): bool
    {
        return $this->config->isItemTypeEnabled(self::ITEM_TYPE, $storeId)
            && $this->config->isBlogAuthorPageEnabled($storeId)
            && in_array($this->config->getBlogAuthorRobots($storeId), ['INDEX,FOLLOW', 'NOINDEX,FOLLOW'], true);
    }
}
