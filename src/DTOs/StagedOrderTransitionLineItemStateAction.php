<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StagedOrderTransitionLineItemStateAction extends DTO
{
    #[Required]
    public string $action;

    public string $actualTransitionDate;

    #[Required]
    public StateResourceIdentifier $fromState;

    public string $lineItemId;

    public string $lineItemKey;

    #[Required]
    public int $quantity;

    #[Required]
    public StateResourceIdentifier $toState;
}
