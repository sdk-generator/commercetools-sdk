<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class SetPricesAction extends \CommercetoolsSDK\DTOs\Product\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'prices',
    ];

    protected const array VALIDATION = [
        'prices' => [
            'maxItems' => 100,
        ],
    ];

    /**
     * The Embedded Prices to set.
     *
     * If any two Embedded Prices in this array have the same key, a [DuplicatePriceKey](ctp:api:type:DuplicatePriceKeyError) error is returned.
     *
     * If any two Embedded Prices in this array have the same price scope, a [DuplicatePriceScope](ctp:api:type:DuplicatePriceScopeError) error is returned.
     *
     * If any two Embedded Prices in this array have overlapping validity periods within the same price scope, an [OverlappingPriceValidity](ctp:api:type:OverlappingPriceValidityError) error is returned. An Embedded Price without validity period does not conflict with an Embedded Price defined for a time period.
     */
    public \CommercetoolsSDK\Collections\Price\DraftArray $prices {
        set {
            $this->assigning('prices', $value);
            $this->prices = $value;
        }
    }
    /**
     * The `sku` of the ProductVariant to update.
     */
    public string $sku;
    /**
     * Whether only the staged ProductVariant is updated. If `false`, both the current and staged ProductVariant are updated.
     */
    public bool $staged;
    /**
     * The `id` of the ProductVariant to update.
     * Format: int64
     */
    public int $variantId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'prices' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->prices = new \CommercetoolsSDK\Collections\Price\DraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Price\Draft::class)) : parent::assignMember($name, $value),
            'sku' => is_string($value) ? $this->sku = $value : parent::assignMember($name, $value),
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            'variantId' => is_int($value) ? $this->variantId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
