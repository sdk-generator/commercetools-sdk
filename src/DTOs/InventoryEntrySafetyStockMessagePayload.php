<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class InventoryEntrySafetyStockMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required, Format('int32')]
    public int $quantityOnStock;

    #[Required]
    public string $sku;

    public ChannelReference $supplyChannel;
}
