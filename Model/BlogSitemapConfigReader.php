<?php
/**
 * Copyright © Magefan (support@magefan.com). All rights reserved.
 * Please visit Magefan.com for license details (https://magefan.com/end-user-license-agreement).
 */

declare(strict_types=1);

namespace Magefan\BlogSitemap\Model;

class BlogSitemapConfigReader implements BlogSitemapConfigReaderInterface
{
    /**
     * Config path to blogsitemap valid paths
     */
    public const XML_PATH_SITEMAP_VALID_PATHS = Config::XML_PATH_SITEMAP_VALID_PATHS;

    /**
     * Config path to valid file paths
     */
    public const XML_PATH_PUBLIC_FILES_VALID_PATHS = Config::XML_PATH_PUBLIC_FILES_VALID_PATHS;

    /**
     * Maximum number of URLs per file config path
     */
    public const XML_PATH_MAX_LINES = Config::XML_PATH_MAX_LINES;

    /**
     * Maximum file size config path
     */
    public const XML_PATH_MAX_FILE_SIZE = Config::XML_PATH_MAX_FILE_SIZE;

    /**
     * Search Engine Submission Settings
     */
    public const XML_PATH_SUBMISSION_ROBOTS = Config::XML_PATH_SUBMISSION_ROBOTS;

    /**
     * Include post image setting
     */
    public const XML_PATH_POST_IMAGES_INCLUDE = Config::XML_PATH_POST_IMAGES_INCLUDE;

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
    public function getEnableSubmissionRobots($storeId)
    {
        return (int)$this->config->isSubmissionRobotsEnabled($storeId);
    }

    /**
     * @inheritdoc
     */
    public function getMaximumFileSize($storeId)
    {
        return $this->config->getMaximumFileSize($storeId);
    }

    /**
     * @inheritdoc
     */
    public function getMaximumLinesNumber($storeId)
    {
        return $this->config->getMaximumLinesNumber($storeId);
    }

    /**
     * @inheritdoc
     */
    public function getPostImageIncludePolicy($storeId): string
    {
        return $this->config->getPostImageIncludePolicy($storeId);
    }

    /**
     * @inheritdoc
     */
    public function getValidPaths(): array
    {
        return $this->config->getValidPaths();
    }
}
