<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Variant;

final class Values extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'attributes',
        'prices',
    ];

    /**
     * Attributes of the [ProductVariant](ctp:api:type:ProductVariant).
     */
    public \CommercetoolsSDK\Collections\AttributeArray $attributes;
    /**
     * Embedded Prices of the [ProductVariant](ctp:api:type:ProductVariant).
     */
    public \CommercetoolsSDK\Collections\Price\DraftArray $prices;
    /**
     * SKU of the [ProductVariant](ctp:api:type:ProductVariant).
     */
    public string $sku;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'attributes' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->attributes = new \CommercetoolsSDK\Collections\AttributeArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Attribute::class)) : parent::assignMember($name, $value),
            'prices' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->prices = new \CommercetoolsSDK\Collections\Price\DraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Price\Draft::class)) : parent::assignMember($name, $value),
            'sku' => is_string($value) ? $this->sku = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
