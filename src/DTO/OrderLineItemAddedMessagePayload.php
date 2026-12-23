<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderLineItemAddedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public int $addedQuantity;

    #[Required]
    public LineItem $lineItem;
}
