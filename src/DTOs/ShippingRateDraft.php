<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class ShippingRateDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'price',
    ];

    public \CommercetoolsSDK\DTOs\Money $freeAbove;
    public \CommercetoolsSDK\DTOs\Money $price;
    /**
     * Price tiers for the ShippingRate.
     */
    public \CommercetoolsSDK\Collections\ShippingRatePriceTierArray $tiers;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'freeAbove' => $value instanceof \stdClass ? $this->freeAbove = new \CommercetoolsSDK\DTOs\Money($value) : parent::assignMember($name, $value),
            'price' => $value instanceof \stdClass ? $this->price = new \CommercetoolsSDK\DTOs\Money($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
