<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class Data extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'attributes',
        'categories',
        'masterVariant',
        'name',
        'searchKeywords',
        'slug',
        'variants',
    ];

    protected const array VALIDATION = [
        'variants' => [
            'maxItems' => 100,
        ],
    ];

    /**
     * Product Attributes according to the respective [AttributeDefinition](ctp:api:type:AttributeDefinition).
     * **Not supported** by [Product Projection Search](/projects/product-projection-search).
     */
    public \CommercetoolsSDK\Collections\AttributeArray $attributes;
    /**
     * [Categories](ctp:api:type:Category) assigned to the Product.
     */
    public \CommercetoolsSDK\Collections\Category\ReferenceArray $categories;
    public \CommercetoolsSDK\DTOs\Category\OrderHints $categoryOrderHints;
    public \CommercetoolsSDK\DTOs\Variant\Reference $defaultVariant;
    public \CommercetoolsSDK\DTOs\LocalizedString $description;
    public \CommercetoolsSDK\DTOs\Product\Variant $masterVariant;
    public \CommercetoolsSDK\DTOs\LocalizedString $metaDescription;
    public \CommercetoolsSDK\DTOs\LocalizedString $metaKeywords;
    public \CommercetoolsSDK\DTOs\LocalizedString $metaTitle;
    public \CommercetoolsSDK\DTOs\LocalizedString $name;
    public \CommercetoolsSDK\DTOs\Search\Keywords $searchKeywords;
    public \CommercetoolsSDK\DTOs\LocalizedString $slug;
    /**
     * Additional Product Variants.
     *
     * Empty when the Project has the [ProductCatalogModel](ctp:api:type:ProductCatalogModel) `Modular`. Use the [Variants API](/projects/variants) instead.
     */
    public \CommercetoolsSDK\Collections\Product\VariantArray $variants {
        set {
            $this->assigning('variants', $value);
            $this->variants = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'attributes' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->attributes = new \CommercetoolsSDK\Collections\AttributeArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Attribute::class)) : parent::assignMember($name, $value),
            'masterVariant' => $value instanceof \stdClass ? $this->masterVariant = new \CommercetoolsSDK\DTOs\Product\Variant($value) : parent::assignMember($name, $value),
            'variants' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->variants = new \CommercetoolsSDK\Collections\Product\VariantArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Product\Variant::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
