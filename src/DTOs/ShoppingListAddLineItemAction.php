<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class ShoppingListAddLineItemAction extends DTO
{
    #[Required]
    public string $action;

    public string $addedAt;

    public CustomFieldsDraft $custom;

    #[Pattern('^[a-zA-Z0-9_-]'), Length(min: 2, max: 256)]
    public string $key;

    public string $productId;

    #[Range(min: 1)]
    public int $quantity;

    public string $sku;

    public int $variantId;
}
