<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class MyShoppingListRemoveTextLineItemAction extends DTO
{
    #[Required]
    public string $action;

    #[Range(min: 1)]
    public int $quantity;

    public string $textLineItemId;

    public string $textLineItemKey;
}
