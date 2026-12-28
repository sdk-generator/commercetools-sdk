<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Length, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class InventoryEntryDraft extends DTO
{
    public CustomFieldsDraft $custom;

    public string $expectedDelivery;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    #[Range(min: 1)]
    public int $maxCartQuantity;

    #[Range(min: 1)]
    public int $minCartQuantity;

    #[Required]
    public int $quantityOnStock;

    #[Format('int32'), Range(min: 1, max: 44640)]
    public int $reservationExpirationInMinutes;

    public int $restockableInDays;

    #[Required]
    public string $sku;

    public InventoryEntryStockLevels $stockLevels;

    public ChannelResourceIdentifier $supplyChannel;
}
