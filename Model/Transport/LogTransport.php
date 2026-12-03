<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\Sms\Model\Transport;

use Hryvinskyi\Sms\Api\Data\SmsMessageInterface;
use Hryvinskyi\Sms\Api\SmsTransportInterface;
use Hryvinskyi\Sms\Exception\SmsUnavailableException;
use Magento\Framework\App\State;
use Psr\Log\LoggerInterface;

/**
 * Writes each text message, number and text, as one line of a log file, for development
 *
 * It works only in developer mode. In any other mode (default or production) it writes nothing and refuses the
 * message: the line would put a person's number and the text, a code perhaps, into a file, and nobody would receive
 * the message.
 */
class LogTransport implements SmsTransportInterface
{
    public const CODE = 'log';

    /**
     * @param LoggerInterface $logger
     * @param State $appState
     */
    public function __construct(
        private readonly LoggerInterface $logger,
        private readonly State $appState
    ) {
    }

    /**
     * @inheritDoc
     */
    public function getCode(): string
    {
        return self::CODE;
    }

    /**
     * @inheritDoc
     */
    public function getLabel(): string
    {
        return (string) __('Log file (development only)');
    }

    /**
     * @inheritDoc
     */
    public function send(SmsMessageInterface $message, int $storeId): void
    {
        if ($this->appState->getMode() !== State::MODE_DEVELOPER) {
            throw new SmsUnavailableException();
        }

        $this->logger->info(sprintf('SMS to %s: %s', $message->getRecipient()->getE164(), $message->getText()));
    }
}
