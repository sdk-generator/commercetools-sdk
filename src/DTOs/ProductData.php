<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    CategoryOrderHints, LocalizedString, ProductDataAttributes, ProductDataCategories, ProductDataVariants,
    SearchKeywords
};
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class ProductData extends DTO
{
    #[Required]
    public ProductDataAttributes $attributes;

    #[Required]
    public ProductDataCategories $categories;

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

    #[Required, Items(max: 100)]
    public ProductDataVariants $variants;
}
