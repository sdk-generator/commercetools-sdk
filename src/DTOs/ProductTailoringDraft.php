<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{LocalizedString, ProductTailoringAttributeArray, ProductVariantTailoringDraftArray};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductTailoringDraft extends DTO
{
    public ProductTailoringAttributeArray $attributes;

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

    public ProductVariantTailoringDraftArray $variants;
}
