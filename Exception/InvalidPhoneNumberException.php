<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\Sms\Exception;

use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Phrase;

/**
 * A phone number is not in international form; the default message tells a person how to type it
 *
 * @api
 */
class InvalidPhoneNumberException extends LocalizedException
{
    /**
     * @param Phrase|null $phrase the message; null for the default one
     * @param \Exception|null $cause
     * @param int $code
     */
    public function __construct(?Phrase $phrase = null, ?\Exception $cause = null, $code = 0)
    {
        parent::__construct(
            $phrase ?? __('Enter the phone number with its country code, for example +45 12 34 56 78.'),
            $cause,
            $code
        );
    }
}
