<?php
/**
 * Copyright © Magefan (support@magefan.com). All rights reserved.
 * Please visit Magefan.com for license details (https://magefan.com/end-user-license-agreement).
 */

declare(strict_types=1);

namespace Magefan\BlogSitemap\Model;

use Magento\Backend\App\Area\FrontNameResolver;
use Magento\Framework\Mail\Template\TransportBuilder;
use Magento\Framework\Translate\Inline\StateInterface;
use Magento\Store\Model\Store;
use Psr\Log\LoggerInterface;

class EmailNotification
{
    /**
     * @var StateInterface
     */
    private $inlineTranslation;

    /**
     * @var Config
     */
    private $config;

    /**
     * @var TransportBuilder
     */
    private $transportBuilder;

    /**
     * @var LoggerInterface
     */
    private $logger;

    /**
     * @param StateInterface $inlineTranslation
     * @param TransportBuilder $transportBuilder
     * @param Config $config
     * @param LoggerInterface $logger
     */
    public function __construct(
        StateInterface $inlineTranslation,
        TransportBuilder $transportBuilder,
        Config $config,
        LoggerInterface $logger
    ) {
        $this->inlineTranslation = $inlineTranslation;
        $this->config = $config;
        $this->transportBuilder = $transportBuilder;
        $this->logger = $logger;
    }

    /**
     * Send error email if blogsitemap generated with errors
     *
     * @param array $errors
     * @return void
     */
    public function sendErrors($errors): void
    {
        $this->inlineTranslation->suspend();
        try {
            $this->transportBuilder->setTemplateIdentifier(
                $this->config->getErrorEmailTemplate()
            )->setTemplateOptions(
                [
                    'area' => FrontNameResolver::AREA_CODE,
                    'store' => Store::DEFAULT_STORE_ID,
                ]
            )->setTemplateVars(
                ['warnings' => implode("\n", (array)$errors)]
            )->setFromByScope(
                $this->config->getErrorEmailIdentity()
            )->addTo(
                $this->config->getErrorEmailRecipient()
            );

            $transport = $this->transportBuilder->getTransport();
            $transport->sendMessage();
        } catch (\Exception $e) {
            $this->logger->error('Blog Sitemap sendErrors: ' . $e->getMessage());
        } finally {
            $this->inlineTranslation->resume();
        }
    }
}
