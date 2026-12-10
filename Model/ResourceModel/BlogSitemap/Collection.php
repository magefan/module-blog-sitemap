<?php
/**
 * Copyright © Magefan (support@magefan.com). All rights reserved.
 * Please visit Magefan.com for license details (https://magefan.com/end-user-license-agreement).
 */

declare(strict_types=1);

namespace Magefan\BlogSitemap\Model\ResourceModel\BlogSitemap;

/**
 * BlogSitemap resource model collection
 * @api
 * @since 2.0.0
 */
class Collection extends \Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection
{
    /**
     * @var string
     */
    protected $_idFieldName = 'blogsitemap_id';

    /**
     * Init collection
     *
     * @return void
     */
    public function _construct(): void
    {
        $this->_init(
            \Magefan\BlogSitemap\Model\BlogSitemap::class,
            \Magefan\BlogSitemap\Model\ResourceModel\BlogSitemap::class
        );
    }

    /**
     * Filter collection by specified store ids
     *
     * @param array|int[] $storeIds
     * @return $this
     */
    public function addStoreFilter($storeIds)
    {
        $this->getSelect()->where('main_table.store_id IN (?)', $storeIds);
        return $this;
    }
}
