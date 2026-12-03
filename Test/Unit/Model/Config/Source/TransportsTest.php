<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\Sms\Test\Unit\Model\Config\Source;

use Hryvinskyi\Sms\Model\Config\Source\Transports;
use Hryvinskyi\Sms\Model\TransportPool;
use Hryvinskyi\Sms\Test\Unit\Fake\TransportFake;
use PHPUnit\Framework\TestCase;

/**
 * The transport setting offers every registered transport, its code as the value and its label as the text
 */
class TransportsTest extends TestCase
{
    public function testEveryRegisteredTransportIsOfferedByItsCodeAndLabel(): void
    {
        $source = new Transports(new TransportPool([
            'first' => new TransportFake('log', 'Log file (development only)'),
            'second' => new TransportFake('gateway', 'Gateway'),
        ]));

        self::assertSame(
            [
                ['value' => 'log', 'label' => 'Log file (development only)'],
                ['value' => 'gateway', 'label' => 'Gateway'],
            ],
            $source->toOptionArray()
        );
    }
}
