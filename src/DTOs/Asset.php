<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{AssetSourceArray, LocalizedString, Strings};
use \SDKRuntime\Attributes\{Length, Pattern, Required};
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

    #[Required, Length(min: 1)]
    public AssetSourceArray $sources;

    public Strings $tags;
}
