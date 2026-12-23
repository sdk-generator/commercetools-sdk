<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{LocalizedString, ProductTailoringDataAttributes, ProductTailoringDataVariants};
use \SDKRuntime\Models\DTO;

final class ProductTailoringData extends DTO
{
    public ProductTailoringDataAttributes $attributes;

    public LocalizedString $description;

    public LocalizedString $metaDescription;

    public LocalizedString $metaKeywords;

    public LocalizedString $metaTitle;

    public LocalizedString $name;

    public LocalizedString $slug;

    public ProductTailoringDataVariants $variants;
}
