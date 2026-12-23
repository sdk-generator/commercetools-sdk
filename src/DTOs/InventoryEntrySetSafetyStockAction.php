<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class InventoryEntrySetSafetyStockAction extends DTO
{
    #[Required]
    public string $action;

    #[Format('int32')]
    public int $quantity;
}
