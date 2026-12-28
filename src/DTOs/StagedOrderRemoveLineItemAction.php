<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class StagedOrderRemoveLineItemAction extends DTO
{
    #[Required]
    public string $action;

    public Money $externalPrice;

    public ExternalLineItemTotalPrice $externalTotalPrice;

    public string $lineItemId;

    public string $lineItemKey;

    #[Range(min: 1)]
    public int $quantity;

    public ItemShippingDetailsDraft $shippingDetailsToRemove;
}
