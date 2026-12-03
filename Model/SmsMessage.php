<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\Sms\Model;

use Hryvinskyi\Sms\Api\Data\PhoneNumberInterface;
use Hryvinskyi\Sms\Api\Data\SmsMessageInterface;

/**
 * One text message for one phone number
 */
class SmsMessage implements SmsMessageInterface
{
    /**
     * @param PhoneNumberInterface $recipient
     * @param string $text
     */
    public function __construct(
        private readonly PhoneNumberInterface $recipient,
        private readonly string $text
    ) {
    }

    /**
     * @inheritDoc
     */
    public function getRecipient(): PhoneNumberInterface
    {
        return $this->recipient;
    }

    /**
     * @inheritDoc
     */
    public function getText(): string
    {
        return $this->text;
    }
}
