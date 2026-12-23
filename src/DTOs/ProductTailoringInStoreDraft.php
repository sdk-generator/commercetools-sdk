<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    LocalizedString, ProductTailoringInStoreDraftAttributes, ProductTailoringInStoreDraftVariants
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductTailoringInStoreDraft extends DTO
{
    public ProductTailoringInStoreDraftAttributes $attributes;

    public LocalizedString $description;

    public string $key;

    public LocalizedString $metaDescription;

    public LocalizedString $metaKeywords;

    public LocalizedString $metaTitle;

    public LocalizedString $name;

    #[Required]
    public ProductResourceIdentifier $product;

    public bool $publish;

    public LocalizedString $slug;

    public ProductTailoringInStoreDraftVariants $variants;
}
