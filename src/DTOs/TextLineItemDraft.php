<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\LocalizedString;
use \SDKRuntime\Attributes\{Length, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class TextLineItemDraft extends DTO
{
    public string $addedAt;

    public CustomFieldsDraft $custom;

    public LocalizedString $description;

    #[Pattern('^[a-zA-Z0-9_-]'), Length(min: 2, max: 256)]
    public string $key;

    #[Required]
    public LocalizedString $name;

    #[Range(min: 1)]
    public int $quantity;
}
