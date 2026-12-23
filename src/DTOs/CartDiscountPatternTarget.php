<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{CartDiscountPatternTargetTargetPattern, CartDiscountPatternTargetTriggerPattern};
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
    public CartDiscountPatternTargetTargetPattern $targetPattern;

    #[Required]
    public CartDiscountPatternTargetTriggerPattern $triggerPattern;
}
