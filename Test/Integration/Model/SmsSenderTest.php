<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\Sms\Test\Integration\Model;

use Hryvinskyi\Sms\Api\PhoneNumberParserInterface;
use Hryvinskyi\Sms\Api\SmsMessageFactoryInterface;
use Hryvinskyi\Sms\Api\SmsSenderInterface;
use Magento\Store\Model\StoreManagerInterface;
use Magento\TestFramework\Fixture\Config;
use Magento\TestFramework\Helper\Bootstrap;
use PHPUnit\Framework\TestCase;

/**
 * The sender the container builds finds the log transport the store's configuration names in the transport pool,
 * and outside production that transport writes the message to var/log/sms.log
 *
 * The parser, the message factory and the sender all come from the container, so their preferences and the
 * generated factories behind them take part. The run reads only what it appended to the log file, and its text is
 * unique, so a line another run wrote cannot answer for it.
 */
class SmsSenderTest extends TestCase
{
    #[Config('sms/general/transport', 'log', 'store', 'default')]
    public function testTheLogTransportConfiguredForTheStoreWritesTheMessageToItsLogFile(): void
    {
        $objectManager = Bootstrap::getObjectManager();
        $parser = $objectManager->get(PhoneNumberParserInterface::class);
        $messages = $objectManager->get(SmsMessageFactoryInterface::class);
        $sender = $objectManager->get(SmsSenderInterface::class);
        $storeManager = $objectManager->get(StoreManagerInterface::class);
        self::assertInstanceOf(PhoneNumberParserInterface::class, $parser);
        self::assertInstanceOf(SmsMessageFactoryInterface::class, $messages);
        self::assertInstanceOf(SmsSenderInterface::class, $sender);
        self::assertInstanceOf(StoreManagerInterface::class, $storeManager);
        $logFile = BP . '/var/log/sms.log';
        clearstatcache(true, $logFile);
        $offset = is_file($logFile) ? (int) filesize($logFile) : 0;
        $text = 'Your code is ' . bin2hex(random_bytes(6));

        $sender->send(
            $messages->create($parser->parse('+45 12 34 56 78'), $text),
            (int) $storeManager->getStore('default')->getId()
        );

        clearstatcache(true, $logFile);
        self::assertFileExists($logFile);
        $appended = (string) file_get_contents($logFile, false, null, $offset);
        self::assertStringContainsString('SMS to +4512345678: ' . $text, $appended);
    }
}
