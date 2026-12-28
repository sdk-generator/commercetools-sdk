<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{AssetArray, CategoryReferenceArray, LocalizedString, StoreKeyReferenceArray};
use \CommercetoolsSDK\Collections\Category\Warnings;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Category extends DTO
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
    public CategoryReferenceArray $ancestors;

    public AssetArray $assets;

    public CreatedBy $createdBy;

    public CustomFields $custom;

    public LocalizedString $description;

    public string $externalId;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    public LastModifiedBy $lastModifiedBy;

    public LocalizedString $metaDescription;

    public LocalizedString $metaKeywords;

    public LocalizedString $metaTitle;

    #[Required]
    public LocalizedString $name;

    #[Required]
    public string $orderHint;

    public CategoryReference $parent;

    #[Required]
    public LocalizedString $slug;

    #[Required]
    public StoreKeyReferenceArray $stores;

    public Warnings $warnings;
}
