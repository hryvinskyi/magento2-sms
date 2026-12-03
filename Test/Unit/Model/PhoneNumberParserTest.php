<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\Sms\Test\Unit\Model;

use Hryvinskyi\Sms\Api\Data\PhoneNumberInterfaceFactory;
use Hryvinskyi\Sms\Exception\InvalidPhoneNumberException;
use Hryvinskyi\Sms\Model\PhoneNumber;
use Hryvinskyi\Sms\Model\PhoneNumberParser;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * A phone number is typed with its country code, in international form, and comes out in E.164
 *
 * Spaces, hyphens, dots and brackets are punctuation and are dropped; a leading 00 is the international prefix. A
 * number without a country code is refused rather than read in some country's national form, and a number has from
 * 8 to 15 digits.
 */
class PhoneNumberParserTest extends TestCase
{
    /**
     * @return array<string, array{string, string}>
     */
    public static function acceptedNumbers(): array
    {
        return [
            'spaces between the groups' => ['+45 12 34 56 78', '+4512345678'],
            'the 00 prefix, with hyphens' => ['0045-12-34-56-78', '+4512345678'],
            'brackets around the area code' => ['+1 (415) 555-0100', '+14155550100'],
            'dots between the groups' => ['+45.12.34.56.78', '+4512345678'],
            'the fewest digits, 8' => ['+12345678', '+12345678'],
            'the most digits, 15' => ['+123456789012345', '+123456789012345'],
        ];
    }

    #[DataProvider('acceptedNumbers')]
    public function testANumberWithItsCountryCodeComesOutInE164(string $input, string $e164): void
    {
        self::assertSame($e164, $this->parser()->parse($input)->getE164());
    }

    /**
     * @return array<string, array{string}>
     */
    public static function refusedNumbers(): array
    {
        return [
            'no country code' => ['12345678'],
            'one digit too few, 7' => ['+1234567'],
            'one digit too many, 16' => ['+1234567890123456'],
            'a letter among the digits' => ['+45 12a45678'],
        ];
    }

    #[DataProvider('refusedNumbers')]
    public function testANumberOutsideTheInternationalFormIsRefusedWithAnExample(string $input): void
    {
        $this->expectException(InvalidPhoneNumberException::class);
        $this->expectExceptionMessage('Enter the phone number with its country code, for example +45 12 34 56 78.');

        $this->parser()->parse($input);
    }

    /**
     * The parser over a factory that builds the real phone number value
     *
     * @return PhoneNumberParser
     */
    private function parser(): PhoneNumberParser
    {
        $factory = $this->createStub(PhoneNumberInterfaceFactory::class);
        $factory->method('create')->willReturnCallback(
            static function (array $data): PhoneNumber {
                $e164 = $data['e164'] ?? null;
                if (!is_string($e164)) {
                    throw new \LogicException('The parser hands the phone number factory no "e164" string.');
                }

                return new PhoneNumber($e164);
            }
        );

        return new PhoneNumberParser($factory);
    }
}
