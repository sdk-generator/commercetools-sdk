<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StagedOrderSetLineItemTaxAmountAction extends DTO
{
    #[Required]
    public string $action;

    public ExternalTaxAmountDraft $externalTaxAmount;

    public string $lineItemId;

    public string $lineItemKey;

    public string $shippingKey;
}
