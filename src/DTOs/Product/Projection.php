<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class Projection extends \CommercetoolsSDK\DTOs\Base\Resource
{
    public const array REQUIRED_FIELDS = [
        'attributes',
        'categories',
        'createdAt',
        'id',
        'lastModifiedAt',
        'masterVariant',
        'name',
        'productType',
        'slug',
        'variants',
        'version',
    ];

    /**
     * Attributes according to the respective [AttributeDefinition](ctp:api:type:AttributeDefinitionDraft).
     */
    public \CommercetoolsSDK\Collections\AttributeArray $attributes;
    /**
     * [Categories](ctp:api:type:Category) assigned to the [Product](ctp:api:type:Product).
     */
    public \CommercetoolsSDK\Collections\Category\ReferenceArray $categories;
    public \CommercetoolsSDK\DTOs\Category\OrderHints $categoryOrderHints;
    public \CommercetoolsSDK\DTOs\LocalizedString $description;
    /**
     * Whether the staged data is different from the current data.
     */
    public bool $hasStagedChanges;
    /**
     * User-defined unique identifier of the [Product](ctp:api:type:Product).
     */
    public string $key;
    public \CommercetoolsSDK\DTOs\Product\Variant $masterVariant;
    public \CommercetoolsSDK\DTOs\LocalizedString $metaDescription;
    public \CommercetoolsSDK\DTOs\LocalizedString $metaKeywords;
    public \CommercetoolsSDK\DTOs\LocalizedString $metaTitle;
    public \CommercetoolsSDK\DTOs\LocalizedString $name;
    public \CommercetoolsSDK\Enums\PriceMode\ProductEnum $priceMode;
    public \CommercetoolsSDK\DTOs\Product\TypeReference $productType;
    /**
     * Whether the [Product](ctp:api:type:Product) is [published](ctp:api:type:CurrentStaged).
     */
    public bool $published;
    public \CommercetoolsSDK\DTOs\Review\RatingStatistics $reviewRatingStatistics;
    public \CommercetoolsSDK\DTOs\Search\Keywords $searchKeywords;
    public \CommercetoolsSDK\DTOs\LocalizedString $slug;
    public \CommercetoolsSDK\DTOs\State\Reference $state;
    public \CommercetoolsSDK\DTOs\TaxCategory\Reference $taxCategory;
    /**
     * Additional Product Variants.
     *
     * Empty when the Project has the [ProductCatalogModel](ctp:api:type:ProductCatalogModel) `Modular`. Use the [Variant Projections API](/projects/variant-projections) instead.
     */
    public \CommercetoolsSDK\Collections\Product\VariantArray $variants;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'attributes' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->attributes = new \CommercetoolsSDK\Collections\AttributeArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Attribute::class)) : parent::assignMember($name, $value),
            'hasStagedChanges' => is_bool($value) ? $this->hasStagedChanges = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'masterVariant' => $value instanceof \stdClass ? $this->masterVariant = new \CommercetoolsSDK\DTOs\Product\Variant($value) : parent::assignMember($name, $value),
            'priceMode' => is_string($value) ? $this->priceMode = \CommercetoolsSDK\Enums\PriceMode\ProductEnum::from($value) : parent::assignMember($name, $value),
            'published' => is_bool($value) ? $this->published = $value : parent::assignMember($name, $value),
            'reviewRatingStatistics' => $value instanceof \stdClass ? $this->reviewRatingStatistics = new \CommercetoolsSDK\DTOs\Review\RatingStatistics($value) : parent::assignMember($name, $value),
            'variants' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->variants = new \CommercetoolsSDK\Collections\Product\VariantArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Product\Variant::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
