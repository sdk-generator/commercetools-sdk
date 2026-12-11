<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

/**
 * Represents a Product Variant embedded in a [Product](ctp:api:type:Product).
 *
 * Only available for Projects with the [ProductCatalogModel](ctp:api:type:ProductCatalogModel) `Classic`.
 * When the Project has the `Modular` catalog model, use the [Variants API](/projects/variants) instead.
 */
final class Variant extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'id',
    ];

    protected const array VALIDATION = [
        'prices' => [
            'maxItems' => 100,
        ],
    ];

    /**
     * Media assets of the Product Variant.
     */
    public \CommercetoolsSDK\Collections\AssetArray $assets;
    /**
     * Variant Attributes according to the respective [AttributeDefinition](ctp:api:type:AttributeDefinition).
     */
    public \CommercetoolsSDK\Collections\AttributeArray $attributes;
    public \CommercetoolsSDK\DTOs\Product\VariantAvailability $availability;
    /**
     * A unique, sequential identifier of the Product Variant within the Product.
     * Format: int64
     */
    public int $id;
    /**
     * Images of the Product Variant.
     */
    public \CommercetoolsSDK\Collections\ImageArray $images;
    /**
     * Whether the Product Variant matches the search query.
     * Only available in response to a [Product Projection Search](/api/projects/product-projection-search) request.
     */
    public bool $isMatchingVariant;
    /**
     * User-defined identifier of the ProductVariant. Unique among ProductVariants in the same Product.
     *
     * This is different from [Product](ctp:api:type:Product) `key`.
     */
    public string $key;
    public \CommercetoolsSDK\DTOs\Price $price;
    /**
     * If the Product is [projected by Store](/api/projects/productProjections#projection-by-store), this field only contains Embedded Prices that are valid for that Store.
     *
     * Cannot contain two Embedded Prices with the same scopes (currency, country, Customer Group, Channel, `validFrom` and `validUntil`).
     */
    public \CommercetoolsSDK\Collections\PriceArray $prices {
        set {
            $this->assigning('prices', $value);
            $this->prices = $value;
        }
    }
    /**
     * Only available when [Product price selection](/api/projects/productProjections#product-price-selection) is used.
     * Cannot be used in a [Query Predicate](/api/predicates/query).
     */
    public \CommercetoolsSDK\Collections\PriceArray $recurrencePrices;
    public \CommercetoolsSDK\DTOs\ScopedPrice $scopedPrice;
    /**
     * Only available in response to a [Product Projection Search](/api/projects/product-projection-search) request
     * with [Product price selection](/api/projects/productProjections#product-price-selection).
     */
    public bool $scopedPriceDiscounted;
    /**
     * User-defined SKU of the Product Variant. Unique across all ProductVariants in a Project.
     */
    public string $sku;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'assets' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->assets = new \CommercetoolsSDK\Collections\AssetArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Asset::class)) : parent::assignMember($name, $value),
            'attributes' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->attributes = new \CommercetoolsSDK\Collections\AttributeArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Attribute::class)) : parent::assignMember($name, $value),
            'availability' => $value instanceof \stdClass ? $this->availability = new \CommercetoolsSDK\DTOs\Product\VariantAvailability($value) : parent::assignMember($name, $value),
            'id' => is_int($value) ? $this->id = $value : parent::assignMember($name, $value),
            'images' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->images = new \CommercetoolsSDK\Collections\ImageArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Image::class)) : parent::assignMember($name, $value),
            'isMatchingVariant' => is_bool($value) ? $this->isMatchingVariant = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'price' => $value instanceof \stdClass ? $this->price = new \CommercetoolsSDK\DTOs\Price($value) : parent::assignMember($name, $value),
            'prices' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->prices = new \CommercetoolsSDK\Collections\PriceArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Price::class)) : parent::assignMember($name, $value),
            'recurrencePrices' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->recurrencePrices = new \CommercetoolsSDK\Collections\PriceArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Price::class)) : parent::assignMember($name, $value),
            'scopedPrice' => $value instanceof \stdClass ? $this->scopedPrice = new \CommercetoolsSDK\DTOs\ScopedPrice($value) : parent::assignMember($name, $value),
            'scopedPriceDiscounted' => is_bool($value) ? $this->scopedPriceDiscounted = $value : parent::assignMember($name, $value),
            'sku' => is_string($value) ? $this->sku = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
