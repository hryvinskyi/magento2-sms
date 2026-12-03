<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\Sms\Test\Unit\Fake;

use Hryvinskyi\Sms\Api\Data\SmsMessageInterface;
use Hryvinskyi\Sms\Api\SmsTransportInterface;

/**
 * A transport that keeps every message it is handed, with the store it was handed for
 */
class TransportFake implements SmsTransportInterface
{
    /**
     * @var list<array{message: SmsMessageInterface, storeId: int}>
     */
    public array $sent = [];

    /**
     * @param string $code
     * @param string $label
     */
    public function __construct(private readonly string $code, private readonly string $label = '')
    {
    }

    /**
     * @inheritDoc
     */
    public function getCode(): string
    {
        return $this->code;
    }

    /**
     * @inheritDoc
     */
    public function getLabel(): string
    {
        return $this->label;
    }

    /**
     * @inheritDoc
     */
    public function send(SmsMessageInterface $message, int $storeId): void
    {
        $this->sent[] = ['message' => $message, 'storeId' => $storeId];
    }
}
