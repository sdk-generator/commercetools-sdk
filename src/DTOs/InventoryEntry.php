<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Length, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class InventoryEntry extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required]
    public string $id;

    #[Required]
    public string $lastModifiedAt;

    #[Required]
    public int $version;

    #[Required]
    public int $availableQuantity;

    public CreatedBy $createdBy;

    public CustomFields $custom;

    public string $expectedDelivery;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    public LastModifiedBy $lastModifiedBy;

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

    public ChannelReference $supplyChannel;
}
