<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Zone;

/**
 * Defines shipping rates in different currencies for a specific [Zone](ctp:api:type:Zone).
 */
final class Rate extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'shippingRates',
        'zone',
    ];

    /**
     * Shipping rates defined per currency.
     */
    public \CommercetoolsSDK\Collections\ShippingRateArray $shippingRates;
    public \CommercetoolsSDK\DTOs\Zone\Reference $zone;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'shippingRates' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->shippingRates = new \CommercetoolsSDK\Collections\ShippingRateArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\ShippingRate::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
