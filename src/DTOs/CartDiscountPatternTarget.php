<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\CartDiscountPatternTarget\{TargetPattern, TriggerPattern};
use \CommercetoolsSDK\Enums\SelectionMode;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CartDiscountPatternTarget extends DTO
{
    #[Required]
    public string $type;

    public int $maxOccurrence;

    #[Required]
    public SelectionMode $selectionMode;

    #[Required]
    public TargetPattern $targetPattern;

    #[Required]
    public TriggerPattern $triggerPattern;
}
