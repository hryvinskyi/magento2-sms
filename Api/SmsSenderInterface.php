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
 * Sends a text message through the transport the store's configuration names (sms/general/transport)
 *
 * @api
 */
interface SmsSenderInterface
{
    /**
     * Send one text message
     *
     * @param SmsMessageInterface $message
     * @param int $storeId the store whose configuration chooses the transport
     * @return void
     * @throws SmsUnavailableException when no registered transport has the configured code, or the transport
     *     cannot send now
     */
    public function send(SmsMessageInterface $message, int $storeId): void;
}
