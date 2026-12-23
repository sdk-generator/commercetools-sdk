<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\CartApplyDeltaToCustomLineItemShippingDetailsTargetsActionTargetsDelta;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CartApplyDeltaToCustomLineItemShippingDetailsTargetsAction extends DTO
{
    #[Required]
    public string $action;

    public string $customLineItemId;

    public string $customLineItemKey;

    #[Required]
    public CartApplyDeltaToCustomLineItemShippingDetailsTargetsActionTargetsDelta $targetsDelta;
}
