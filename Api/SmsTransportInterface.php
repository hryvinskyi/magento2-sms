<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\Sms\Api;

use Hryvinskyi\Sms\Api\Data\SmsMessageInterface;
use Hryvinskyi\Sms\Exception\SmsUnavailableException;

/**
 * A way to deliver text messages, chosen by its code in the store's configuration
 *
 * Extension point: a module that talks to a provider adds one item, named by the transport's code, to the
 * `transports` argument of \Hryvinskyi\Sms\Model\TransportPool in its global etc/di.xml. An area di.xml that names
 * that argument replaces the whole list in that area instead of adding to it. The transport is then offered in the
 * "Text Messages" configuration and found by its getCode().
 *
 * @api
 */
interface SmsTransportInterface
{
    /**
     * The code the configuration stores: lower-case letters, digits and underscores
     *
     * @return string
     */
    public function getCode(): string;

    /**
     * The name the configuration shows, translated
     *
     * @return string
     */
    public function getLabel(): string;

    /**
     * Deliver one text message
     *
     * @param SmsMessageInterface $message
     * @param int $storeId
     * @return void
     * @throws SmsUnavailableException when the message cannot be sent now; its message is fit to show a person
     */
    public function send(SmsMessageInterface $message, int $storeId): void;
}
