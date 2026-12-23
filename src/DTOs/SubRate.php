<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class SubRate extends DTO
{
    #[Required, Range(min: 0, max: 1)]
    public float $amount;

    #[Required]
    public string $name;
}
