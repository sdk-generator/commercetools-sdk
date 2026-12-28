<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\LocalizedString;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class MyShoppingListAddTextLineItemAction extends DTO
{
    #[Required]
    public string $action;

    public string $addedAt;

    public CustomFieldsDraft $custom;

    public LocalizedString $description;

    #[Pattern('^[a-zA-Z0-9_-]'), Length(min: 2, max: 256)]
    public string $key;

    #[Required]
    public LocalizedString $name;

    public int $quantity;
}
