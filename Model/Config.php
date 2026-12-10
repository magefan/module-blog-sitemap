<?php
/**
 * Copyright © Magefan (support@magefan.com). All rights reserved.
 * Please visit Magefan.com for license details (https://magefan.com/end-user-license-agreement).
 */

declare(strict_types=1);

namespace Magefan\BlogSitemap\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

class Config
{
    /**
     * Extension enabled config path
     */
    public const XML_PATH_EXTENSION_ENABLED = 'blogsitemap/general/enabled';

    /**
     * Scheduled generation enabled config path
     */
    public const XML_PATH_GENERATION_ENABLED = 'blogsitemap/generate/enabled';

    /**
     * Error email template config path
     */
    public const XML_PATH_ERROR_TEMPLATE = 'blogsitemap/generate/error_email_template';

    /**
     * Error email sender config path
     */
    public const XML_PATH_ERROR_IDENTITY = 'blogsitemap/generate/error_email_identity';

    /**
     * Error email recipient config path
     */
    public const XML_PATH_ERROR_RECIPIENT = 'blogsitemap/generate/error_email';

    /**
     * Blog sitemap valid paths config path
     */
    public const XML_PATH_SITEMAP_VALID_PATHS = 'blogsitemap/file/valid_paths';

    /**
     * Public files valid paths config path
     */
    public const XML_PATH_PUBLIC_FILES_VALID_PATHS = 'general/file/public_files_valid_paths';

    /**
     * Maximum number of URLs per file config path
     */
    public const XML_PATH_MAX_LINES = 'blogsitemap/limit/max_lines';

    /**
     * Maximum file size config path
     */
    public const XML_PATH_MAX_FILE_SIZE = 'blogsitemap/limit/max_file_size';

    /**
     * Submission to robots.txt config path
     */
    public const XML_PATH_SUBMISSION_ROBOTS = 'blogsitemap/search_engines/submission_robots';

    /**
     * Include post images config path
     */
    public const XML_PATH_POST_IMAGES_INCLUDE = 'blogsitemap/post/image_include';

    /**
     * Blog author page robots config path
     */
    public const XML_PATH_BLOG_AUTHOR_ROBOTS = 'mfblog/author/robots';

    /**
     * Blog author page enabled config path
     */
    public const XML_PATH_BLOG_AUTHOR_PAGE_ENABLED = 'mfblog/author/page_enabled';

    /**
     * Blog advanced permalink enabled config path
     */
    public const XML_PATH_BLOG_ADVANCED_PERMALINK_ENABLED = 'mfblog/advanced_permalink/enabled';

    /**
     * Blog redirect to URL without slash config path
     */
    public const XML_PATH_BLOG_REDIRECT_TO_NO_SLASH = 'mfblog/permalink/redirect_to_no_slash';

    /**
     * @var ScopeConfigInterface
     */
    private $scopeConfig;

    /**
     * @param ScopeConfigInterface $scopeConfig
     */
    public function __construct(
        ScopeConfigInterface $scopeConfig
    ) {
        $this->scopeConfig = $scopeConfig;
    }

    /**
     * Check if extension is enabled
     *
     * @param int|string|null $storeId
     * @return bool
     */
    public function isEnabled($storeId = null): bool
    {
        return $this->isSetFlag(self::XML_PATH_EXTENSION_ENABLED, $storeId);
    }

    /**
     * Check if scheduled generation is enabled
     *
     * @param int|string|null $storeId
     * @return bool
     */
    public function isGenerationEnabled($storeId = null): bool
    {
        return $this->isEnabled($storeId) && $this->isSetFlag(self::XML_PATH_GENERATION_ENABLED, $storeId);
    }

    /**
     * Get error email template id
     *
     * @param int|string|null $storeId
     * @return string
     */
    public function getErrorEmailTemplate($storeId = null): string
    {
        return (string)$this->getValue(self::XML_PATH_ERROR_TEMPLATE, $storeId);
    }

    /**
     * Get error email sender identity
     *
     * @param int|string|null $storeId
     * @return string
     */
    public function getErrorEmailIdentity($storeId = null): string
    {
        return (string)$this->getValue(self::XML_PATH_ERROR_IDENTITY, $storeId);
    }

    /**
     * Get error email recipient
     *
     * @param int|string|null $storeId
     * @return string
     */
    public function getErrorEmailRecipient($storeId = null): string
    {
        return trim((string)$this->getValue(self::XML_PATH_ERROR_RECIPIENT, $storeId));
    }

    /**
     * Get valid paths for blog sitemap files
     *
     * @return array
     */
    public function getValidPaths(): array
    {
        $sitemapPaths = $this->getValue(self::XML_PATH_SITEMAP_VALID_PATHS);
        $publicPaths = $this->getValue(self::XML_PATH_PUBLIC_FILES_VALID_PATHS);

        return array_merge(
            is_array($sitemapPaths) ? $sitemapPaths : [],
            is_array($publicPaths) ? $publicPaths : []
        );
    }

    /**
     * Get maximum number of URLs per file
     *
     * @param int|string|null $storeId
     * @return int
     */
    public function getMaximumLinesNumber($storeId = null): int
    {
        return (int)$this->getValue(self::XML_PATH_MAX_LINES, $storeId);
    }

    /**
     * Get maximum file size in bytes
     *
     * @param int|string|null $storeId
     * @return int
     */
    public function getMaximumFileSize($storeId = null): int
    {
        return (int)$this->getValue(self::XML_PATH_MAX_FILE_SIZE, $storeId);
    }

    /**
     * Check if blog sitemap links should be added to robots.txt
     *
     * @param int|string|null $storeId
     * @return bool
     */
    public function isSubmissionRobotsEnabled($storeId = null): bool
    {
        return $this->isEnabled($storeId) && $this->isSetFlag(self::XML_PATH_SUBMISSION_ROBOTS, $storeId);
    }

    /**
     * Get post image include policy
     *
     * @param int|string|null $storeId
     * @return string
     */
    public function getPostImageIncludePolicy($storeId = null): string
    {
        return (string)$this->getValue(self::XML_PATH_POST_IMAGES_INCLUDE, $storeId);
    }

    /**
     * Check if item type (index, post, category, tag, author) is enabled
     *
     * @param string $itemType
     * @param int|string|null $storeId
     * @return bool
     */
    public function isItemTypeEnabled(string $itemType, $storeId = null): bool
    {
        return $this->isSetFlag('blogsitemap/' . $itemType . '/enabled', $storeId);
    }

    /**
     * Get item type priority
     *
     * @param string $itemType
     * @param int|string|null $storeId
     * @return string
     */
    public function getItemTypePriority(string $itemType, $storeId = null): string
    {
        return (string)$this->getValue('blogsitemap/' . $itemType . '/priority', $storeId);
    }

    /**
     * Get item type change frequency
     *
     * @param string $itemType
     * @param int|string|null $storeId
     * @return string
     */
    public function getItemTypeChangeFrequency(string $itemType, $storeId = null): string
    {
        return (string)$this->getValue('blogsitemap/' . $itemType . '/changefreq', $storeId);
    }

    /**
     * Get blog author page robots value
     *
     * @param int|string|null $storeId
     * @return string
     */
    public function getBlogAuthorRobots($storeId = null): string
    {
        return (string)$this->getValue(self::XML_PATH_BLOG_AUTHOR_ROBOTS, $storeId);
    }

    /**
     * Check if blog author page is enabled
     *
     * @param int|string|null $storeId
     * @return bool
     */
    public function isBlogAuthorPageEnabled($storeId = null): bool
    {
        return $this->isSetFlag(self::XML_PATH_BLOG_AUTHOR_PAGE_ENABLED, $storeId);
    }

    /**
     * Check if blog advanced permalink is enabled
     *
     * @param int|string|null $storeId
     * @return bool
     */
    public function isBlogAdvancedPermalinkEnabled($storeId = null): bool
    {
        return $this->isSetFlag(self::XML_PATH_BLOG_ADVANCED_PERMALINK_ENABLED, $storeId);
    }

    /**
     * Check if blog redirects to URL without slash
     *
     * @param int|string|null $storeId
     * @return bool
     */
    public function isBlogRedirectToNoSlash($storeId = null): bool
    {
        return $this->isSetFlag(self::XML_PATH_BLOG_REDIRECT_TO_NO_SLASH, $storeId);
    }

    /**
     * Get store config value
     *
     * @param string $path
     * @param int|string|null $storeId
     * @return mixed
     */
    private function getValue(string $path, $storeId = null)
    {
        return $this->scopeConfig->getValue($path, ScopeInterface::SCOPE_STORE, $storeId);
    }

    /**
     * Get store config flag
     *
     * @param string $path
     * @param int|string|null $storeId
     * @return bool
     */
    private function isSetFlag(string $path, $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag($path, ScopeInterface::SCOPE_STORE, $storeId);
    }
}
