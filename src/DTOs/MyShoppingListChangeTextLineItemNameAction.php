<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\LocalizedString;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MyShoppingListChangeTextLineItemNameAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public LocalizedString $name;

    public string $textLineItemId;

    public string $textLineItemKey;
}
