<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    AttributeArray, CategoryOrderHints, CategoryResourceIdentifierArray, LocalizedString, ProductVariantDraftArray,
    SearchKeywords
};
use \CommercetoolsSDK\Enums\ProductPriceMode;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ProductDraft extends DTO
{
    public AttributeArray $attributes;

    public CategoryResourceIdentifierArray $categories;

    public CategoryOrderHints $categoryOrderHints;

    public LocalizedString $description;

    public string $key;

    public ProductVariantDraft $masterVariant;

    public LocalizedString $metaDescription;

    public LocalizedString $metaKeywords;

    public LocalizedString $metaTitle;

    #[Required]
    public LocalizedString $name;

    public ProductPriceMode $priceMode;

    #[Required]
    public ProductTypeResourceIdentifier $productType;

    public bool $publish;

    public SearchKeywords $searchKeywords;

    #[Required]
    public LocalizedString $slug;

    public StateResourceIdentifier $state;

    public TaxCategoryResourceIdentifier $taxCategory;

    #[Length(max: 100)]
    public ProductVariantDraftArray $variants;
}
