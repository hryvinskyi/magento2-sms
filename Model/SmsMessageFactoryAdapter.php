<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\Sms\Model;

use Hryvinskyi\Sms\Api\Data\PhoneNumberInterface;
use Hryvinskyi\Sms\Api\Data\SmsMessageInterface;
use Hryvinskyi\Sms\Api\Data\SmsMessageInterfaceFactory;
use Hryvinskyi\Sms\Api\SmsMessageFactoryInterface;

/**
 * The typed message factory, over the factory the platform generates for the message's contract
 */
class SmsMessageFactoryAdapter implements SmsMessageFactoryInterface
{
    /**
     * @param SmsMessageInterfaceFactory $generated
     */
    public function __construct(private readonly SmsMessageInterfaceFactory $generated)
    {
    }

    /**
     * @inheritDoc
     */
    public function create(PhoneNumberInterface $recipient, string $text): SmsMessageInterface
    {
        return $this->generated->create(['recipient' => $recipient, 'text' => $text]);
    }
}
