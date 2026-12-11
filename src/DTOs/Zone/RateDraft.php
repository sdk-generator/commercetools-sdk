<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Zone;

final class RateDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'shippingRates',
        'zone',
    ];

    /**
     * Shipping rates for the `currencies` configured in the [Project](ctp:api:type:Project). The array must not contain two ShippingRates with the same [CurrencyCode](ctp:api:type:CurrencyCode).
     */
    public \CommercetoolsSDK\Collections\ShippingRateDraftArray $shippingRates;
    public \CommercetoolsSDK\DTOs\Zone\ResourceIdentifier $zone;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'shippingRates' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->shippingRates = new \CommercetoolsSDK\Collections\ShippingRateDraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\ShippingRateDraft::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
