<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class Draft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'name',
        'productType',
        'slug',
    ];

    protected const array VALIDATION = [
        'variants' => [
            'maxItems' => 100,
        ],
    ];

    /**
     * Product Attributes according to the respective [AttributeDefinition](ctp:api:type:AttributeDefinitionDraft).
     * **Not supported** by [Product Projection Search](/projects/product-projection-search).
     */
    public \CommercetoolsSDK\Collections\AttributeArray $attributes;
    /**
     * Categories assigned to the Product.
     */
    public \CommercetoolsSDK\Collections\Category\ResourceIdentifierArray $categories;
    public \CommercetoolsSDK\DTOs\Category\OrderHints $categoryOrderHints;
    public \CommercetoolsSDK\DTOs\LocalizedString $description;
    /**
     * User-defined unique identifier for the Product.
     *
     * This field is optional for backwards compatibility reasons, but we strongly recommend setting it. Keys are mandatory for importing Products with the [Import API](/api/import-export/overview) and the [Merchant Center](/merchant-center/import-data).
     */
    public string $key;
    public \CommercetoolsSDK\DTOs\Product\VariantDraft $masterVariant;
    public \CommercetoolsSDK\DTOs\LocalizedString $metaDescription;
    public \CommercetoolsSDK\DTOs\LocalizedString $metaKeywords;
    public \CommercetoolsSDK\DTOs\LocalizedString $metaTitle;
    public \CommercetoolsSDK\DTOs\LocalizedString $name;
    /**
     * Specifies the type of prices used when looking up a price for the Product.
     */
    public \CommercetoolsSDK\Enums\PriceMode\ProductEnum $priceMode;
    public \CommercetoolsSDK\DTOs\Product\TypeResourceIdentifier $productType;
    /**
     * Whether the platform sets the `published` flag on the resulting [ProductCatalogData](ctp:api:type:ProductCatalogData) to `true`.
     * This makes the current representation retrievable in [Product Projection](/projects/productProjections) endpoints and indexes it for [Product Search](/api/projects/product-search).
     * You can also set this flag later using the [Publish](/projects/products#publish) update action.
     */
    public bool $publish;
    public \CommercetoolsSDK\DTOs\Search\Keywords $searchKeywords;
    public \CommercetoolsSDK\DTOs\LocalizedString $slug;
    public \CommercetoolsSDK\DTOs\State\ResourceIdentifier $state;
    public \CommercetoolsSDK\DTOs\TaxCategory\ResourceIdentifier $taxCategory;
    /**
     * The additional Product Variants for the Product.
     *
     * Must not be provided when the Project has the [ProductCatalogModel](ctp:api:type:ProductCatalogModel) `Modular`. Use the [Variants API](/projects/variants) to create Variants instead.
     */
    public \CommercetoolsSDK\Collections\Product\VariantDraftArray $variants {
        set {
            $this->assigning('variants', $value);
            $this->variants = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'attributes' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->attributes = new \CommercetoolsSDK\Collections\AttributeArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Attribute::class)) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'masterVariant' => $value instanceof \stdClass ? $this->masterVariant = new \CommercetoolsSDK\DTOs\Product\VariantDraft($value) : parent::assignMember($name, $value),
            'priceMode' => is_string($value) ? $this->priceMode = \CommercetoolsSDK\Enums\PriceMode\ProductEnum::from($value) : parent::assignMember($name, $value),
            'publish' => is_bool($value) ? $this->publish = $value : parent::assignMember($name, $value),
            'taxCategory' => $value instanceof \stdClass ? $this->taxCategory = new \CommercetoolsSDK\DTOs\TaxCategory\ResourceIdentifier($value) : parent::assignMember($name, $value),
            'variants' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->variants = new \CommercetoolsSDK\Collections\Product\VariantDraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Product\VariantDraft::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
