<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\Sms\Api;

use Hryvinskyi\Sms\Api\Data\PhoneNumberInterface;
use Hryvinskyi\Sms\Exception\InvalidPhoneNumberException;

/**
 * Reads a phone number a person typed
 *
 * The number must start with its country code, after a plus sign or the international prefix 00. Spaces, hyphens,
 * dots and brackets are dropped. A number in a national form is refused: there is no default country.
 *
 * @api
 */
interface PhoneNumberParserInterface
{
    /**
     * Read the number a person typed
     *
     * @param string $input
     * @return PhoneNumberInterface
     * @throws InvalidPhoneNumberException when the input is not a number with its country code of 8 to 15 digits
     */
    public function parse(string $input): PhoneNumberInterface;
}
