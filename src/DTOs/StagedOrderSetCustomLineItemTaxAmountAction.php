<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StagedOrderSetCustomLineItemTaxAmountAction extends DTO
{
    #[Required]
    public string $action;

    public string $customLineItemId;

    public string $customLineItemKey;

    public ExternalTaxAmountDraft $externalTaxAmount;

    public string $shippingKey;
}
