<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\Sms\Model;

use Hryvinskyi\Sms\Api\Data\PhoneNumberInterface;
use Hryvinskyi\Sms\Exception\InvalidPhoneNumberException;

/**
 * A phone number that cannot exist outside E.164: a plus sign followed by 8 to 15 digits
 */
class PhoneNumber implements PhoneNumberInterface
{
    private const E164_PATTERN = '/^\+[0-9]{8,15}\z/';

    /**
     * @param string $e164
     * @throws InvalidPhoneNumberException for anything but a plus sign followed by 8 to 15 digits
     */
    public function __construct(private readonly string $e164)
    {
        if (preg_match(self::E164_PATTERN, $e164) !== 1) {
            throw new InvalidPhoneNumberException();
        }
    }

    /**
     * @inheritDoc
     */
    public function getE164(): string
    {
        return $this->e164;
    }

    /**
     * @inheritDoc
     */
    public function getMasked(): string
    {
        return substr($this->e164, 0, 3) . ' •••• ' . substr($this->e164, -4);
    }
}
