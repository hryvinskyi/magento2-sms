<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\Sms\Test\Unit\Model\Transport;

use Hryvinskyi\Sms\Exception\SmsUnavailableException;
use Hryvinskyi\Sms\Model\PhoneNumber;
use Hryvinskyi\Sms\Model\SmsMessage;
use Hryvinskyi\Sms\Model\Transport\LogTransport;
use Hryvinskyi\Sms\Test\Unit\Fake\LoggerFake;
use Magento\Framework\App\State;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * The log transport writes a text message to its log only in developer mode; in every other mode it writes nothing
 * and says text messages cannot be sent, because the line holds the phone number and the one-time code in clear
 */
class LogTransportTest extends TestCase
{
    /**
     * @return array<string, array{string}>
     */
    public static function modesOtherThanDeveloper(): array
    {
        return [
            'production' => [State::MODE_PRODUCTION],
            'default' => [State::MODE_DEFAULT],
        ];
    }

    #[DataProvider('modesOtherThanDeveloper')]
    public function testOutsideDeveloperModeNothingIsWrittenAndTextMessagesCannotBeSent(string $mode): void
    {
        $logger = new LoggerFake();

        try {
            $this->transport($mode, $logger)->send($this->message(), 1);
            self::fail('The log transport accepted a text message outside developer mode.');
        } catch (SmsUnavailableException $exception) {
            self::assertSame('Text messages cannot be sent right now.', $exception->getMessage());
        }
        self::assertSame([], $logger->records);
    }

    public function testInDeveloperModeOneLineNamesTheNumberAndTheText(): void
    {
        $logger = new LoggerFake();

        $this->transport(State::MODE_DEVELOPER, $logger)->send($this->message(), 1);

        self::assertSame(['SMS to +4512345678: Your code is 123456'], array_column($logger->records, 'message'));
    }

    /**
     * @param string $mode
     * @param LoggerFake $logger
     * @return LogTransport
     */
    private function transport(string $mode, LoggerFake $logger): LogTransport
    {
        $state = $this->createStub(State::class);
        $state->method('getMode')->willReturn($mode);

        return new LogTransport($logger, $state);
    }

    /**
     * @return SmsMessage
     */
    private function message(): SmsMessage
    {
        return new SmsMessage(new PhoneNumber('+4512345678'), 'Your code is 123456');
    }
}
