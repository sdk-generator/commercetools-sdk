<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    AttributeArray, CategoryOrderHints, CategoryReferenceArray, LocalizedString, ProductVariantArray, SearchKeywords
};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ProductData extends DTO
{
    #[Required]
    public AttributeArray $attributes;

    #[Required]
    public CategoryReferenceArray $categories;

    public CategoryOrderHints $categoryOrderHints;

    public VariantReference $defaultVariant;

    public LocalizedString $description;

    #[Required]
    public ProductVariant $masterVariant;

    public LocalizedString $metaDescription;

    public LocalizedString $metaKeywords;

    public LocalizedString $metaTitle;

    #[Required]
    public LocalizedString $name;

    #[Required]
    public SearchKeywords $searchKeywords;

    #[Required]
    public LocalizedString $slug;

    #[Required, Length(max: 100)]
    public ProductVariantArray $variants;
}
