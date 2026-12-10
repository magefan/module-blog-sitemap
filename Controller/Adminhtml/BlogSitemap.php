<?php
/**
 * Copyright © Magefan (support@magefan.com). All rights reserved.
 * Please visit Magefan.com for license details (https://magefan.com/end-user-license-agreement).
 */

declare(strict_types=1);

namespace Magefan\BlogSitemap\Controller\Adminhtml;

use Magefan\BlogSitemap\Model\BlogSitemapRepository;
use Magefan\Community\Controller\Adminhtml\ActionsV2;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Api\SearchCriteriaBuilder;
use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Framework\Model\AbstractModel;
use Magento\Framework\Registry;
use Magento\Ui\Component\MassAction\Filter;

abstract class BlogSitemap extends ActionsV2
{
    /**
     * Authorization level
     */
    public const ADMIN_RESOURCE = 'Magefan_BlogSitemap::blogsitemap';

    /**
     * Admin menu item id
     */
    public const ACTIVE_MENU = 'Magefan_BlogSitemap::blogsitemap';

    /**
     * Form data persistor key
     */
    public const FORM_SESSION_KEY = 'magefan_blogsitemap_form_data';

    /**
     * Request param with entity id
     */
    public const ID_KEY = 'blogsitemap_id';

    /**
     * System configuration section id
     */
    public const CONFIG_SECTION = 'blogsitemap';

    /**
     * Actions that change data
     */
    public const STATE_CHANGING_ACTIONS = ['save', 'delete', 'generate'];

    /**
     * Actions handled by this controller
     */
    public const PREPARED_ACTIONS = ['index', 'new', 'edit', 'save', 'delete', 'generate'];

    /**
     * Fields that can be set from the edit form
     */
    public const FORM_FIELDS = ['blogsitemap_id', 'blogsitemap_filename', 'blogsitemap_path', 'store_id'];

    /**
     * @param Context $context
     * @param DataPersistorInterface $dataPersistor
     * @param Registry $registry
     * @param Filter $filter
     * @param SearchCriteriaBuilder $searchCriteriaBuilder
     * @param BlogSitemapRepository $repository
     */
    public function __construct(
        Context $context,
        DataPersistorInterface $dataPersistor,
        Registry $registry,
        Filter $filter,
        SearchCriteriaBuilder $searchCriteriaBuilder,
        BlogSitemapRepository $repository
    ) {
        parent::__construct($context, $dataPersistor, $registry, $filter, $searchCriteriaBuilder, $repository);
    }

    /**
     * Keep only form fields in request data
     *
     * @param array $data
     * @return array
     */
    protected function filterParams($data)
    {
        return array_intersect_key(is_array($data) ? $data : [], array_flip(static::FORM_FIELDS));
    }

    /**
     * Get model name for page title
     *
     * @param AbstractModel $model
     * @return string
     */
    protected function getModelName(AbstractModel $model)
    {
        return (string)$model->getBlogsitemapFilename();
    }
}
