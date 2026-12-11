<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class VariantDraft extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'prices' => [
            'maxItems' => 100,
        ],
    ];

    /**
     * Media assets for the Product Variant.
     */
    public \CommercetoolsSDK\Collections\Asset\DraftArray $assets;
    /**
     * Variant Attributes according to the respective [AttributeDefinition](ctp:api:type:AttributeDefinition).
     */
    public \CommercetoolsSDK\Collections\AttributeArray $attributes;
    /**
     * Images for the Product Variant.
     */
    public \CommercetoolsSDK\Collections\ImageArray $images;
    /**
     * User-defined identifier for the ProductVariant. Must be unique among ProductVariants in the same Product.
     */
    public string $key;
    /**
     * The Embedded Prices for the Product Variant.
     * Each Price must have its unique Price scope (with same currency, country, Customer Group, Channel, `validFrom` and `validUntil`).
     */
    public \CommercetoolsSDK\Collections\Price\DraftArray $prices {
        set {
            $this->assigning('prices', $value);
            $this->prices = $value;
        }
    }
    /**
     * User-defined SKU of the Product Variant. Must be unique across all ProductVariants in a Project.
     */
    public string $sku;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'assets' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->assets = new \CommercetoolsSDK\Collections\Asset\DraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Asset\Draft::class)) : parent::assignMember($name, $value),
            'attributes' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->attributes = new \CommercetoolsSDK\Collections\AttributeArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Attribute::class)) : parent::assignMember($name, $value),
            'images' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->images = new \CommercetoolsSDK\Collections\ImageArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Image::class)) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'prices' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->prices = new \CommercetoolsSDK\Collections\Price\DraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Price\Draft::class)) : parent::assignMember($name, $value),
            'sku' => is_string($value) ? $this->sku = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
