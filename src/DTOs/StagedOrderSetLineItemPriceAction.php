<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StagedOrderSetLineItemPriceAction extends DTO
{
    #[Required]
    public string $action;

    public Money $externalPrice;

    public string $lineItemId;

    public string $lineItemKey;
}
