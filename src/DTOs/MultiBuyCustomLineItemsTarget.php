<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\SelectionMode;
use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class MultiBuyCustomLineItemsTarget extends DTO
{
    #[Required]
    public string $type;

    #[Required, Range(min: 1)]
    public int $discountedQuantity;

    public int $maxOccurrence;

    #[Required]
    public string $predicate;

    #[Required]
    public SelectionMode $selectionMode;

    #[Required, Range(min: 2)]
    public int $triggerQuantity;
}
