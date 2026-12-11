<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Variant;

/**
 * A lightweight representation of a [Product's](ctp:api:type:Product) Variants with only the requested Attributes and minimal availability data.
 * Designed for building attribute selectors on product detail pages (PDPs).
 */
final class Attributes extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'attributes',
        'productId',
        'variants',
    ];

    /**
     * Metadata for the requested Attributes, derived from the [ProductType](ctp:api:type:ProductType).
     * Attributes not found in the ProductType are silently omitted.
     */
    public \CommercetoolsSDK\Collections\Variant\AttributesAttributeMetadataArray $attributes;
    /**
     * Unique identifier of the [Product](ctp:api:type:Product).
     */
    public string $productId;
    /**
     * User-defined unique identifier of the [Product](ctp:api:type:Product).
     */
    public string $productKey;
    /**
     * All Variants of the Product with their requested Attributes and availability.
     */
    public \CommercetoolsSDK\Collections\Variant\AttributesVariantArray $variants;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'attributes' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->attributes = new \CommercetoolsSDK\Collections\Variant\AttributesAttributeMetadataArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Variant\AttributesAttributeMetadata::class)) : parent::assignMember($name, $value),
            'productId' => is_string($value) ? $this->productId = $value : parent::assignMember($name, $value),
            'productKey' => is_string($value) ? $this->productKey = $value : parent::assignMember($name, $value),
            'variants' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->variants = new \CommercetoolsSDK\Collections\Variant\AttributesVariantArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Variant\AttributesVariant::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
