<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\Sms\Model\Config\Source;

use Hryvinskyi\Sms\Model\TransportPool;
use Magento\Framework\Data\OptionSourceInterface;

/**
 * The transport setting's options: every registered transport, by its code and its label
 */
class Transports implements OptionSourceInterface
{
    /**
     * @param TransportPool $transports
     */
    public function __construct(private readonly TransportPool $transports)
    {
    }

    /**
     * @inheritDoc
     *
     * @return list<array{value: string, label: string}>
     */
    public function toOptionArray(): array
    {
        $options = [];
        foreach ($this->transports->getAll() as $transport) {
            $options[] = ['value' => $transport->getCode(), 'label' => $transport->getLabel()];
        }

        return $options;
    }
}
