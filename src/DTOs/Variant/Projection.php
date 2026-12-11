<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Variant;

/**
 * A lightweight, read-only projection of a single Variant with embedded Product data.
 * Variant Projections are automatically created and updated when Variants or their parent Products change.
 */
final class Projection extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'assets',
        'attributes',
        'categories',
        'createdAt',
        'default',
        'id',
        'images',
        'name',
        'product',
        'slug',
        'staged',
        'variantId',
        'version',
    ];

    protected const array VALIDATION = [
        'variantId' => [
            'format' => 'int32',
        ],
    ];

    /**
     * Assets of the [Variant](ctp:api:type:Variant).
     */
    public \CommercetoolsSDK\Collections\AssetArray $assets;
    /**
     * Attributes of the [Variant](ctp:api:type:Variant), including product-level Attributes merged at projection time.
     */
    public \CommercetoolsSDK\Collections\AttributeArray $attributes;
    /**
     * [Categories](ctp:api:type:Category) assigned to the parent [Product](ctp:api:type:Product).
     */
    public \CommercetoolsSDK\Collections\Category\ReferenceArray $categories;
    public \CommercetoolsSDK\DTOs\Category\OrderHints $categoryOrderHints;
    /**
     * Date and time (UTC) the Variant Projection was initially created.
     * Format: date-time
     */
    public string $createdAt;
    /**
     * Whether this Variant is the default Variant of its [Product](ctp:api:type:Product) (see [Product.defaultVariant](/projects/products#product)).
     */
    public bool $default;
    public \CommercetoolsSDK\DTOs\LocalizedString $description;
    /**
     * Unique identifier of the Variant within its parent Product.
     */
    public string $id;
    /**
     * Images of the [Variant](ctp:api:type:Variant).
     */
    public \CommercetoolsSDK\Collections\ImageArray $images;
    /**
     * User-defined unique identifier of the [Variant](ctp:api:type:Variant).
     */
    public string $key;
    public \CommercetoolsSDK\DTOs\LocalizedString $name;
    public \CommercetoolsSDK\DTOs\Price $price;
    public \CommercetoolsSDK\DTOs\Product\Reference $product;
    /**
     * SKU of the [Variant](ctp:api:type:Variant).
     */
    public string $sku;
    public \CommercetoolsSDK\DTOs\LocalizedString $slug;
    /**
     * `true` for the staged (draft) projection, `false` for the current (published) projection.
     */
    public bool $staged;
    /**
     * The `id` of the [Variant](ctp:api:type:Variant).
     * Format: int32
     */
    public int $variantId {
        set {
            $this->assigning('variantId', $value);
            $this->variantId = $value;
        }
    }
    /**
     * Current version of the Variant Projection.
     * Format: int64
     */
    public int $version;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'assets' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->assets = new \CommercetoolsSDK\Collections\AssetArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Asset::class)) : parent::assignMember($name, $value),
            'attributes' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->attributes = new \CommercetoolsSDK\Collections\AttributeArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Attribute::class)) : parent::assignMember($name, $value),
            'createdAt' => is_string($value) ? $this->createdAt = $value : parent::assignMember($name, $value),
            'default' => is_bool($value) ? $this->default = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'images' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->images = new \CommercetoolsSDK\Collections\ImageArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Image::class)) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'price' => $value instanceof \stdClass ? $this->price = new \CommercetoolsSDK\DTOs\Price($value) : parent::assignMember($name, $value),
            'sku' => is_string($value) ? $this->sku = $value : parent::assignMember($name, $value),
            'staged' => is_bool($value) ? $this->staged = $value : parent::assignMember($name, $value),
            'variantId' => is_int($value) ? $this->variantId = $value : parent::assignMember($name, $value),
            'version' => is_int($value) ? $this->version = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
