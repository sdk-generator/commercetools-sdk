<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CartSetLineItemTotalPriceAction extends DTO
{
    #[Required]
    public string $action;

    public ExternalLineItemTotalPrice $externalTotalPrice;

    public string $lineItemId;

    public string $lineItemKey;
}
