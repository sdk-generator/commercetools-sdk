<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class InventoryEntryStockLevels extends DTO
{
    #[Format('int32')]
    public int $reorderPoint;

    #[Format('int32')]
    public int $safetyStock;
}
