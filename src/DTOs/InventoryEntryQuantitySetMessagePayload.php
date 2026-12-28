<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class InventoryEntryQuantitySetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public int $newAvailableQuantity;

    #[Required]
    public int $newQuantityOnStock;

    #[Required]
    public int $oldAvailableQuantity;

    #[Required]
    public int $oldQuantityOnStock;

    public string $sku;

    public ChannelReference $supplyChannel;
}
