<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{AssetDraftArray, LocalizedString, StoreResourceIdentifierArray};
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class CategoryDraft extends DTO
{
    public AssetDraftArray $assets;

    public CustomFieldsDraft $custom;

    public LocalizedString $description;

    public string $externalId;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    public LocalizedString $metaDescription;

    public LocalizedString $metaKeywords;

    public LocalizedString $metaTitle;

    #[Required]
    public LocalizedString $name;

    public string $orderHint;

    public CategoryResourceIdentifier $parent;

    #[Required]
    public LocalizedString $slug;

    public StoreResourceIdentifierArray $stores;
}
