<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\Sms\Model;

use Hryvinskyi\Sms\Api\Data\SmsMessageInterface;
use Hryvinskyi\Sms\Api\SmsSenderInterface;
use Hryvinskyi\Sms\Exception\SmsUnavailableException;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

/**
 * Hands a text message to the transport whose code the store's configuration names
 *
 * A store whose configured code no registered transport has cannot send text messages: the message is refused, not
 * sent through some other transport.
 */
class SmsSender implements SmsSenderInterface
{
    public const XML_PATH_TRANSPORT = 'sms/general/transport';

    /**
     * @param TransportPool $transports
     * @param ScopeConfigInterface $scopeConfig
     */
    public function __construct(
        private readonly TransportPool $transports,
        private readonly ScopeConfigInterface $scopeConfig
    ) {
    }

    /**
     * @inheritDoc
     */
    public function send(SmsMessageInterface $message, int $storeId): void
    {
        $code = $this->scopeConfig->getValue(self::XML_PATH_TRANSPORT, ScopeInterface::SCOPE_STORE, $storeId);
        $transport = is_string($code) ? $this->transports->find($code) : null;
        if ($transport === null) {
            throw new SmsUnavailableException();
        }

        $transport->send($message, $storeId);
    }
}
