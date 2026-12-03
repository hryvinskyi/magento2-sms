<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\Sms\Api\Data;

/**
 * One text message for one phone number
 *
 * Create one through \Hryvinskyi\Sms\Api\SmsMessageFactoryInterface.
 *
 * @api
 */
interface SmsMessageInterface
{
    /**
     * The number the message goes to
     *
     * @return PhoneNumberInterface
     */
    public function getRecipient(): PhoneNumberInterface;

    /**
     * The text of the message
     *
     * @return string
     */
    public function getText(): string;
}
