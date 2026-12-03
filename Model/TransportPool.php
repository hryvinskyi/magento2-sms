<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\Sms\Model;

use Hryvinskyi\Sms\Api\SmsTransportInterface;

/**
 * The registered transports, found by the code each one reports
 *
 * The list is the `transports` argument of this class; a module adds a transport in its global etc/di.xml. The
 * name of the item does not matter for the lookup, only the transport's getCode(), so the configured code and the
 * transport that answers to it cannot disagree.
 */
class TransportPool
{
    /**
     * @param array<string,SmsTransportInterface> $transports
     */
    public function __construct(private readonly array $transports = [])
    {
    }

    /**
     * The transport whose code this is, or null when none is registered
     *
     * @param string $code
     * @return SmsTransportInterface|null
     */
    public function find(string $code): ?SmsTransportInterface
    {
        foreach ($this->transports as $transport) {
            if ($transport->getCode() === $code) {
                return $transport;
            }
        }

        return null;
    }

    /**
     * Every registered transport, in the order of the list
     *
     * @return list<SmsTransportInterface>
     */
    public function getAll(): array
    {
        return array_values($this->transports);
    }
}
