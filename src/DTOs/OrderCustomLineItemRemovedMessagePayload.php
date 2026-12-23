<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderCustomLineItemRemovedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public CustomLineItem $customLineItem;

    #[Required]
    public string $customLineItemId;

    public string $customLineItemKey;
}
