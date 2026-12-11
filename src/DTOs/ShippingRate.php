<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class ShippingRate extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'price',
        'tiers',
    ];

    public \CommercetoolsSDK\DTOs\CentPrecisionMoney $freeAbove;
    /**
     * Whether the ShippingRate matches given [Cart](ctp:api:type:Cart) or [Location](ctp:api:type:Location).
     * Only appears in response to requests for [Get ShippingMethods for a Cart](ctp:api:endpoint:/{projectKey}/shipping-methods/matching-cart:GET) or
     * [Get ShippingMethods for a Location](ctp:api:endpoint:/{projectKey}/shipping-methods/matching-location:GET).
     */
    public bool $isMatching;
    public \CommercetoolsSDK\DTOs\CentPrecisionMoney $price;
    /**
     * Price tiers for the ShippingRate.
     */
    public \CommercetoolsSDK\Collections\ShippingRatePriceTierArray $tiers;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'freeAbove' => $value instanceof \stdClass ? $this->freeAbove = new \CommercetoolsSDK\DTOs\CentPrecisionMoney($value) : parent::assignMember($name, $value),
            'isMatching' => is_bool($value) ? $this->isMatching = $value : parent::assignMember($name, $value),
            'price' => $value instanceof \stdClass ? $this->price = new \CommercetoolsSDK\DTOs\CentPrecisionMoney($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
