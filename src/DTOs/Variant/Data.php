<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Variant;

/**
 * Contains the actual data for a Variant in either current (published) or staged (draft) state.
 */
final class Data extends \SDKGenerator\Runtime\DTO
{
    /**
     * Media assets of the Variant.
     */
    public \CommercetoolsSDK\Collections\AssetArray $assets;
    /**
     * Attributes of the Variant according to the respective [AttributeDefinition](ctp:api:type:AttributeDefinition).
     */
    public \CommercetoolsSDK\Collections\AttributeArray $attributes;
    /**
     * Images of the Variant.
     */
    public \CommercetoolsSDK\Collections\ImageArray $images;
    /**
     * User-defined unique SKU of the Variant.
     */
    public string $sku;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'assets' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->assets = new \CommercetoolsSDK\Collections\AssetArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Asset::class)) : parent::assignMember($name, $value),
            'attributes' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->attributes = new \CommercetoolsSDK\Collections\AttributeArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Attribute::class)) : parent::assignMember($name, $value),
            'images' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->images = new \CommercetoolsSDK\Collections\ImageArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Image::class)) : parent::assignMember($name, $value),
            'sku' => is_string($value) ? $this->sku = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
