<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{AssetDraftSources, LocalizedString, Strings};
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class AssetDraft extends DTO
{
    public CustomFieldsDraft $custom;

    public LocalizedString $description;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    #[Required]
    public LocalizedString $name;

    #[Required, Items(min: 1)]
    public AssetDraftSources $sources;

    public Strings $tags;
}
