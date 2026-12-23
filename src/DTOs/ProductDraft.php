<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    CategoryOrderHints, LocalizedString, ProductDraftAttributes, ProductDraftCategories, ProductDraftVariants,
    SearchKeywords
};
use \CommercetoolsSDK\Enums\ProductDraftPriceMode;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class ProductDraft extends DTO
{
    public ProductDraftAttributes $attributes;

    public ProductDraftCategories $categories;

    public CategoryOrderHints $categoryOrderHints;

    public LocalizedString $description;

    public string $key;

    public ProductVariantDraft $masterVariant;

    public LocalizedString $metaDescription;

    public LocalizedString $metaKeywords;

    public LocalizedString $metaTitle;

    #[Required]
    public LocalizedString $name;

    public ProductDraftPriceMode $priceMode;

    #[Required]
    public ProductTypeResourceIdentifier $productType;

    public bool $publish;

    public SearchKeywords $searchKeywords;

    #[Required]
    public LocalizedString $slug;

    public StateResourceIdentifier $state;

    public TaxCategoryResourceIdentifier $taxCategory;

    #[Items(max: 100)]
    public ProductDraftVariants $variants;
}
