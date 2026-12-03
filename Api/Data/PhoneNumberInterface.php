<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\Sms\Api\Data;

/**
 * A phone number in international form: a plus sign followed by 8 to 15 digits, the country code first
 *
 * An instance is valid by construction; create one through PhoneNumberInterfaceFactory or parse one with
 * \Hryvinskyi\Sms\Api\PhoneNumberParserInterface.
 *
 * @api
 */
interface PhoneNumberInterface
{
    /**
     * The number in E.164, for example "+4512345678"
     *
     * @return string
     */
    public function getE164(): string;

    /**
     * The number with all but its first two and last four digits hidden, for example "+45 •••• 5678"
     *
     * @return string
     */
    public function getMasked(): string;
}
