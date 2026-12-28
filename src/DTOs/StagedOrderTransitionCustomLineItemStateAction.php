<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StagedOrderTransitionCustomLineItemStateAction extends DTO
{
    #[Required]
    public string $action;

    public string $actualTransitionDate;

    public string $customLineItemId;

    public string $customLineItemKey;

    #[Required]
    public StateResourceIdentifier $fromState;

    #[Required]
    public int $quantity;

    #[Required]
    public StateResourceIdentifier $toState;
}
