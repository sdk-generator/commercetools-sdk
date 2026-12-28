<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CustomLineItemStateTransitionMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public string $customLineItemId;

    public string $customLineItemKey;

    #[Required]
    public StateReference $fromState;

    #[Required]
    public int $quantity;

    #[Required]
    public StateReference $toState;

    #[Required]
    public string $transitionDate;
}
