<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{AttributeGroupDraftAttributes, LocalizedString};
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class AttributeGroupDraft extends DTO
{
    #[Required]
    public AttributeGroupDraftAttributes $attributes;

    public LocalizedString $description;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    #[Required]
    public LocalizedString $name;
}
