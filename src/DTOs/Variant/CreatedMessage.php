<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Variant;

final class CreatedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'product',
        'publish',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'variantId',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Assets of the Variant.
     */
    public \CommercetoolsSDK\Collections\AssetArray $assets;
    /**
     * Attributes of the Variant.
     */
    public \CommercetoolsSDK\Collections\AttributeArray $attributes;
    /**
     * Images of the Variant.
     */
    public \CommercetoolsSDK\Collections\ImageArray $images;
    /**
     * User-defined unique identifier of the Variant.
     */
    public string $key;
    public \CommercetoolsSDK\DTOs\Product\Reference $product;
    /**
     * Whether the Variant was published.
     */
    public bool $publish;
    /**
     * SKU of the Variant.
     */
    public string $sku;
    /**
     * Unique identifier of the Variant within its parent Product.
     */
    public int $variantId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'assets' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->assets = new \CommercetoolsSDK\Collections\AssetArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Asset::class)) : parent::assignMember($name, $value),
            'attributes' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->attributes = new \CommercetoolsSDK\Collections\AttributeArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Attribute::class)) : parent::assignMember($name, $value),
            'images' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->images = new \CommercetoolsSDK\Collections\ImageArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Image::class)) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'publish' => is_bool($value) ? $this->publish = $value : parent::assignMember($name, $value),
            'sku' => is_string($value) ? $this->sku = $value : parent::assignMember($name, $value),
            'variantId' => is_int($value) ? $this->variantId = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
