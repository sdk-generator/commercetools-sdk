<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{LocalizedString, ProductTailoringDraftAttributes, ProductTailoringDraftVariants};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductTailoringDraft extends DTO
{
    public ProductTailoringDraftAttributes $attributes;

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

    #[Required]
    public StoreResourceIdentifier $store;

    public ProductTailoringDraftVariants $variants;
}
