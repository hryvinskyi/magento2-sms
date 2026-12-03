<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\Sms\Test\Unit\Model;

use Hryvinskyi\Sms\Exception\SmsUnavailableException;
use Hryvinskyi\Sms\Model\PhoneNumber;
use Hryvinskyi\Sms\Model\SmsMessage;
use Hryvinskyi\Sms\Model\SmsSender;
use Hryvinskyi\Sms\Model\TransportPool;
use Hryvinskyi\Sms\Test\Unit\Fake\TransportFake;
use Magento\Framework\App\Config\ScopeConfigInterface;
use PHPUnit\Framework\TestCase;

/**
 * A text message goes to the transport whose code the store's configuration names; a store whose configured code no
 * registered transport has cannot send text messages
 */
class SmsSenderTest extends TestCase
{
    private const STORE_ID = 3;

    public function testTheTransportConfiguredForTheStoreReceivesTheMessage(): void
    {
        $configured = new TransportFake('gateway');
        $other = new TransportFake('log');
        $message = new SmsMessage(new PhoneNumber('+4512345678'), 'Your code is 123456');

        $this->sender('gateway', ['first' => $other, 'second' => $configured])->send($message, self::STORE_ID);

        self::assertSame([['message' => $message, 'storeId' => self::STORE_ID]], $configured->sent);
        self::assertSame([], $other->sent);
    }

    public function testAStoreWhoseConfiguredTransportIsNotRegisteredCannotSendATextMessage(): void
    {
        $registered = new TransportFake('log');

        try {
            $this->sender('removed', ['log' => $registered])->send(
                new SmsMessage(new PhoneNumber('+4512345678'), 'Your code is 123456'),
                self::STORE_ID
            );
            self::fail('A text message was sent with no transport of the configured code.');
        } catch (SmsUnavailableException $exception) {
            self::assertSame('Text messages cannot be sent right now.', $exception->getMessage());
        }
        self::assertSame([], $registered->sent);
    }

    /**
     * A sender whose configuration names the code only at the store scope of the test's store
     *
     * @param string $code
     * @param array<string, TransportFake> $transports
     * @return SmsSender
     */
    private function sender(string $code, array $transports): SmsSender
    {
        $config = $this->createStub(ScopeConfigInterface::class);
        $config->method('getValue')->willReturnCallback(
            static fn (string $path, string $scopeType = 'default', mixed $scopeCode = null): ?string =>
                $path === 'sms/general/transport' && $scopeType === 'store' && $scopeCode === self::STORE_ID
                    ? $code
                    : null
        );

        return new SmsSender(new TransportPool($transports), $config);
    }
}
