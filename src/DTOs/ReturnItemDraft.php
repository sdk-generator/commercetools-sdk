<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\ReturnShipmentState;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class ReturnItemDraft extends DTO
{
    public string $comment;

    public CustomFieldsDraft $custom;

    public string $customLineItemId;

    #[Pattern('^[a-zA-Z0-9_-]'), Length(min: 2, max: 256)]
    public string $key;

    public string $lineItemId;

    #[Required]
    public int $quantity;

    #[Required]
    public ReturnShipmentState $shipmentState;
}
