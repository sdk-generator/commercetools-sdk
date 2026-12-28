<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\InventoryMode;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CartSetLineItemInventoryModeAction extends DTO
{
    #[Required]
    public string $action;

    public InventoryMode $inventoryMode;

    public string $lineItemId;

    public string $lineItemKey;
}
