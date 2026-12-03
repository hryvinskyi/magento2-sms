<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\Sms\Test\Unit\Model;

use Hryvinskyi\Sms\Model\PhoneNumber;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * A masked number shows the plus sign, the first two digits and the last four, and hides the rest
 */
class PhoneNumberTest extends TestCase
{
    /**
     * @return array<string, array{string, string}>
     */
    public static function maskedNumbers(): array
    {
        return [
            'a number of 10 digits' => ['+4512345678', '+45 •••• 5678'],
            'the shortest number, 8 digits' => ['+12345678', '+12 •••• 5678'],
        ];
    }

    #[DataProvider('maskedNumbers')]
    public function testAMaskedNumberShowsOnlyItsFirstTwoAndLastFourDigits(string $e164, string $masked): void
    {
        self::assertSame($masked, (new PhoneNumber($e164))->getMasked());
    }
}
