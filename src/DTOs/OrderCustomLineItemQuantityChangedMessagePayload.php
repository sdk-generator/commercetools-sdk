<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderCustomLineItemQuantityChangedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public string $customLineItemId;

    public string $customLineItemKey;

    #[Required]
    public int $oldQuantity;

    #[Required]
    public int $quantity;
}
