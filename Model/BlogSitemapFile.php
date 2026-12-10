<?php
/**
 * Copyright © Magefan (support@magefan.com). All rights reserved.
 * Please visit Magefan.com for license details (https://magefan.com/end-user-license-agreement).
 */

declare(strict_types=1);

namespace Magefan\BlogSitemap\Model;

use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\Exception\FileSystemException;
use Magento\Framework\Exception\ValidatorException;
use Magento\Framework\Filesystem;

class BlogSitemapFile
{
    /**
     * @var Filesystem
     */
    private $filesystem;

    /**
     * @param Filesystem $filesystem
     */
    public function __construct(
        Filesystem $filesystem
    ) {
        $this->filesystem = $filesystem;
    }

    /**
     * Delete generated blog sitemap file
     *
     * @param string|null $path
     * @param string|null $filename
     * @return void
     * @throws FileSystemException
     * @throws ValidatorException
     */
    public function delete(?string $path, ?string $filename): void
    {
        $path = trim((string)$path, '/');
        $filename = (string)$filename;
        if (!preg_match('#^[a-zA-Z0-9_\.]+$#', $filename)) {
            return;
        }

        $directory = $this->filesystem->getDirectoryWrite(DirectoryList::PUB);
        $filePath = ($path !== '' ? $path . '/' : '') . $filename;
        if ($directory->isFile($filePath)) {
            $directory->delete($filePath);
        }
    }
}
