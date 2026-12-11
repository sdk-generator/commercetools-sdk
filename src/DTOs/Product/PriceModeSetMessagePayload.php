<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class PriceModeSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'to',
        'type',
    ];

    public \CommercetoolsSDK\Enums\PriceMode\ProductEnum $to;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'to' => is_string($value) ? $this->to = \CommercetoolsSDK\Enums\PriceMode\ProductEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
