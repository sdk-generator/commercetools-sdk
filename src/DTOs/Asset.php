<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{AssetSources, LocalizedString, Strings};
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Asset extends DTO
{
    public CustomFields $custom;

    public LocalizedString $description;

    #[Required]
    public string $id;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    #[Required]
    public LocalizedString $name;

    #[Required, Items(min: 1)]
    public AssetSources $sources;

    public Strings $tags;
}
