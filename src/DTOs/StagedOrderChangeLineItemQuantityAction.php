<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class StagedOrderChangeLineItemQuantityAction extends DTO
{
    #[Required]
    public string $action;

    public Money $externalPrice;

    public ExternalLineItemTotalPrice $externalTotalPrice;

    public string $lineItemId;

    public string $lineItemKey;

    #[Required, Range(min: 0)]
    public int $quantity;
}
