<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class SetPriceModeAction extends \CommercetoolsSDK\DTOs\Product\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    /**
     * Specifies which type of Prices should be used when looking up a price for the Product.
     */
    public \CommercetoolsSDK\Enums\PriceMode\ProductEnum $priceMode;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'priceMode' => is_string($value) ? $this->priceMode = \CommercetoolsSDK\Enums\PriceMode\ProductEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
