<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class CountOnCustomLineItemUnits extends DTO
{
    #[Required]
    public string $type;

    public int $excludeCount;

    #[Range(min: 1)]
    public int $maxCount;

    #[Range(min: 0)]
    public int $minCount;

    #[Required]
    public string $predicate;
}
