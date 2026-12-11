<?php
/**
 * Copyright © Magefan (support@magefan.com). All rights reserved.
 * Please visit Magefan.com for license details (https://magefan.com/end-user-license-agreement).
 */

declare(strict_types=1);

namespace Magefan\BlogSitemap\Block\Adminhtml\Grid\Renderer;

/**
 * BlogSitemap grid action column renderer
 */
class Action extends \Magento\Backend\Block\Widget\Grid\Column\Renderer\Action
{
    /**
     * @param \Magento\Framework\DataObject $row
     * @return string
     */
    public function render(\Magento\Framework\DataObject $row)
    {
        $this->getColumn()->setActions(
            [
                [
                    'url' => $this->getUrl(
                        'adminhtml/blogsitemap/generate',
                        ['blogsitemap_id' => $row->getBlogsitemapId()]
                    ),
                    'caption' => __('Generate'),
                    /* Generate accepts POST only */
                    'onclick' => "var url = this.href; require(['mage/dataPost'], function (dataPost) { "
                        . "dataPost().postData({action: url, data: {form_key: window.FORM_KEY}}); }); return false;",
                ],
            ]
        );
        return parent::render($row);
    }
}
