<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class TaxPortionDraft extends DTO
{
    #[Required]
    public Money $amount;

    public string $name;

    #[Required, Range(min: 0, max: 1)]
    public float $rate;
}
