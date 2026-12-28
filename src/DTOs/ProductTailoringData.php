<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{LocalizedString, ProductTailoringAttributeArray, ProductVariantTailoringArray};
use \SDKRuntime\Models\DTO;

final class ProductTailoringData extends DTO
{
    public ProductTailoringAttributeArray $attributes;

    public LocalizedString $description;

    public LocalizedString $metaDescription;

    public LocalizedString $metaKeywords;

    public LocalizedString $metaTitle;

    public LocalizedString $name;

    public LocalizedString $slug;

    public ProductVariantTailoringArray $variants;
}
