<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class LineItemStateTransitionMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public StateReference $fromState;

    #[Required]
    public string $lineItemId;

    public string $lineItemKey;

    #[Required]
    public int $quantity;

    #[Required]
    public StateReference $toState;

    #[Required]
    public string $transitionDate;
}
