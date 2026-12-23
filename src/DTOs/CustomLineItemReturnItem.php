<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\{ReturnPaymentState, ReturnShipmentState};
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class CustomLineItemReturnItem extends DTO
{
    public string $comment;

    #[Required]
    public string $createdAt;

    public CustomFields $custom;

    #[Required]
    public string $id;

    #[Pattern('^[a-zA-Z0-9_-]'), Length(min: 2, max: 256)]
    public string $key;

    #[Required]
    public string $lastModifiedAt;

    #[Required]
    public ReturnPaymentState $paymentState;

    #[Required]
    public int $quantity;

    #[Required]
    public ReturnShipmentState $shipmentState;

    #[Required]
    public string $type;

    #[Required]
    public string $customLineItemId;
}
