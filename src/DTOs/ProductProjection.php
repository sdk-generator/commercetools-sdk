<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    CategoryOrderHints, LocalizedString, ProductProjectionAttributes, ProductProjectionCategories,
    ProductProjectionVariants, SearchKeywords
};
use \CommercetoolsSDK\Enums\ProductPriceModeEnum;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductProjection extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required]
    public string $id;

    #[Required]
    public string $lastModifiedAt;

    #[Required]
    public int $version;

    #[Required]
    public ProductProjectionAttributes $attributes;

    #[Required]
    public ProductProjectionCategories $categories;

    public CategoryOrderHints $categoryOrderHints;

    public LocalizedString $description;

    public bool $hasStagedChanges;

    public string $key;

    #[Required]
    public ProductVariant $masterVariant;

    public LocalizedString $metaDescription;

    public LocalizedString $metaKeywords;

    public LocalizedString $metaTitle;

    #[Required]
    public LocalizedString $name;

    public ProductPriceModeEnum $priceMode;

    #[Required]
    public ProductTypeReference $productType;

    public bool $published;

    public ReviewRatingStatistics $reviewRatingStatistics;

    public SearchKeywords $searchKeywords;

    #[Required]
    public LocalizedString $slug;

    public StateReference $state;

    public TaxCategoryReference $taxCategory;

    #[Required]
    public ProductProjectionVariants $variants;
}
