<?php
/**
 * Copyright © Magefan (support@magefan.com). All rights reserved.
 * Please visit Magefan.com for license details (https://magefan.com/end-user-license-agreement).
 */

declare(strict_types=1);

namespace Magefan\BlogSitemap\Model\Config\Backend;

use Magento\Framework\Exception\LocalizedException;

class Priority extends \Magento\Framework\App\Config\Value
{
    /**
     * Validate priority value
     *
     * @return $this
     * @throws LocalizedException
     */
    public function beforeSave()
    {
        $value = $this->getValue();
        if ((string)$value !== ''
            && (!is_numeric($value) || (float)$value < 0 || (float)$value > 1)
        ) {
            throw new LocalizedException(__('The priority must be between 0 and 1.'));
        }

        return parent::beforeSave();
    }
}
