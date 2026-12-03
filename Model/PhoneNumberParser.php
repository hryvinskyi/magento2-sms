<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\Sms\Model;

use Hryvinskyi\Sms\Api\Data\PhoneNumberInterface;
use Hryvinskyi\Sms\Api\Data\PhoneNumberInterfaceFactory;
use Hryvinskyi\Sms\Api\PhoneNumberParserInterface;

/**
 * Drops the punctuation people type between digits, turns the international prefix 00 into a plus sign, and leaves
 * the rest to the phone number value, which refuses anything but E.164
 */
class PhoneNumberParser implements PhoneNumberParserInterface
{
    /** Spaces, hyphens, dots and brackets */
    private const PUNCTUATION_PATTERN = '/[\s\-.()]/';

    /**
     * @param PhoneNumberInterfaceFactory $phoneNumberFactory
     */
    public function __construct(private readonly PhoneNumberInterfaceFactory $phoneNumberFactory)
    {
    }

    /**
     * @inheritDoc
     */
    public function parse(string $input): PhoneNumberInterface
    {
        $number = (string) preg_replace(self::PUNCTUATION_PATTERN, '', $input);
        if (str_starts_with($number, '00')) {
            $number = '+' . substr($number, 2);
        }

        return $this->phoneNumberFactory->create(['e164' => $number]);
    }
}
