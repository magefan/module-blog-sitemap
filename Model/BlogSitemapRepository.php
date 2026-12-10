<?php
/**
 * Copyright © Magefan (support@magefan.com). All rights reserved.
 * Please visit Magefan.com for license details (https://magefan.com/end-user-license-agreement).
 */

declare(strict_types=1);

namespace Magefan\BlogSitemap\Model;

use Magefan\BlogSitemap\Model\ResourceModel\BlogSitemap as BlogSitemapResource;
use Magefan\BlogSitemap\Model\ResourceModel\BlogSitemap\CollectionFactory;
use Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Api\SearchResultsInterface;
use Magento\Framework\Api\SearchResultsInterfaceFactory;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;

class BlogSitemapRepository
{
    /**
     * @var BlogSitemapResource
     */
    private $resource;

    /**
     * @var BlogSitemapFactory
     */
    private $blogSitemapFactory;

    /**
     * @var CollectionFactory
     */
    private $collectionFactory;

    /**
     * @var SearchResultsInterfaceFactory
     */
    private $searchResultsFactory;

    /**
     * @var CollectionProcessorInterface
     */
    private $collectionProcessor;

    /**
     * @var BlogSitemapFile
     */
    private $blogSitemapFile;

    /**
     * @param BlogSitemapResource $resource
     * @param BlogSitemapFactory $blogSitemapFactory
     * @param CollectionFactory $collectionFactory
     * @param SearchResultsInterfaceFactory $searchResultsFactory
     * @param CollectionProcessorInterface $collectionProcessor
     * @param BlogSitemapFile $blogSitemapFile
     */
    public function __construct(
        BlogSitemapResource $resource,
        BlogSitemapFactory $blogSitemapFactory,
        CollectionFactory $collectionFactory,
        SearchResultsInterfaceFactory $searchResultsFactory,
        CollectionProcessorInterface $collectionProcessor,
        BlogSitemapFile $blogSitemapFile
    ) {
        $this->resource = $resource;
        $this->blogSitemapFactory = $blogSitemapFactory;
        $this->collectionFactory = $collectionFactory;
        $this->searchResultsFactory = $searchResultsFactory;
        $this->collectionProcessor = $collectionProcessor;
        $this->blogSitemapFile = $blogSitemapFile;
    }

    /**
     * Get blog sitemap factory
     *
     * @return BlogSitemapFactory
     */
    public function getFactory(): BlogSitemapFactory
    {
        return $this->blogSitemapFactory;
    }

    /**
     * Save blog sitemap
     *
     * @param BlogSitemap $blogSitemap
     * @return BlogSitemap
     * @throws CouldNotSaveException
     * @throws LocalizedException
     */
    public function save(BlogSitemap $blogSitemap): BlogSitemap
    {
        try {
            $this->resource->save($blogSitemap);
        } catch (LocalizedException $e) {
            throw $e;
        } catch (\Exception $e) {
            throw new CouldNotSaveException(__('Unable to save the blog sitemap: %1', $e->getMessage()), $e);
        }

        return $blogSitemap;
    }

    /**
     * Get blog sitemap by id
     *
     * @param int|string $blogSitemapId
     * @return BlogSitemap
     * @throws NoSuchEntityException
     */
    public function getById($blogSitemapId): BlogSitemap
    {
        $blogSitemap = $this->blogSitemapFactory->create();
        $this->resource->load($blogSitemap, (int)$blogSitemapId);
        if (!$blogSitemap->getId()) {
            throw new NoSuchEntityException(__('Blog sitemap with id "%1" does not exist.', $blogSitemapId));
        }

        return $blogSitemap;
    }

    /**
     * Get blog sitemap list
     *
     * @param SearchCriteriaInterface $searchCriteria
     * @return SearchResultsInterface
     */
    public function getList(SearchCriteriaInterface $searchCriteria): SearchResultsInterface
    {
        $collection = $this->collectionFactory->create();
        $this->collectionProcessor->process($searchCriteria, $collection);

        $searchResults = $this->searchResultsFactory->create();
        $searchResults->setSearchCriteria($searchCriteria);
        $searchResults->setItems($collection->getItems());
        $searchResults->setTotalCount($collection->getSize());

        return $searchResults;
    }

    /**
     * Delete blog sitemap record and its generated file
     *
     * @param BlogSitemap $blogSitemap
     * @return bool
     * @throws CouldNotDeleteException
     */
    public function delete(BlogSitemap $blogSitemap): bool
    {
        try {
            $this->blogSitemapFile->delete(
                $blogSitemap->getBlogsitemapPath(),
                $blogSitemap->getBlogsitemapFilename()
            );
            $this->resource->delete($blogSitemap);
        } catch (\Exception $e) {
            throw new CouldNotDeleteException(__('Unable to delete the blog sitemap: %1', $e->getMessage()), $e);
        }

        return true;
    }

    /**
     * Delete blog sitemap by id
     *
     * @param int|string $blogSitemapId
     * @return bool
     * @throws CouldNotDeleteException
     * @throws NoSuchEntityException
     */
    public function deleteById($blogSitemapId): bool
    {
        return $this->delete($this->getById($blogSitemapId));
    }
}
