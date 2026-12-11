<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

class ShippingRateInputType extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public \CommercetoolsSDK\Enums\ShippingRateTierTypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'type' => is_string($value) ? $this->type = \CommercetoolsSDK\Enums\ShippingRateTierTypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
