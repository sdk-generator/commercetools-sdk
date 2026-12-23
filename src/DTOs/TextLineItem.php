<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\LocalizedString;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class TextLineItem extends DTO
{
    #[Required]
    public string $addedAt;

    public CustomFields $custom;

    public LocalizedString $description;

    #[Required]
    public string $id;

    #[Pattern('^[a-zA-Z0-9_-]'), Length(min: 2, max: 256)]
    public string $key;

    #[Required]
    public LocalizedString $name;

    #[Required]
    public int $quantity;
}
