<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\Sms\Api;

use Hryvinskyi\Sms\Api\Data\PhoneNumberInterface;
use Hryvinskyi\Sms\Api\Data\SmsMessageInterface;

/**
 * Creates a text message
 *
 * @api
 */
interface SmsMessageFactoryInterface
{
    /**
     * Create a message of this text for this number
     *
     * @param PhoneNumberInterface $recipient
     * @param string $text
     * @return SmsMessageInterface
     */
    public function create(PhoneNumberInterface $recipient, string $text): SmsMessageInterface;
}
