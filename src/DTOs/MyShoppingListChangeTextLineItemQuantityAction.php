<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class MyShoppingListChangeTextLineItemQuantityAction extends DTO
{
    #[Required]
    public string $action;

    #[Required, Range(min: 0)]
    public int $quantity;

    public string $textLineItemId;

    public string $textLineItemKey;
}
