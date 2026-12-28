<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class PriceFunction extends DTO
{
    #[Required, Pattern('^[A-Z]{3}0?$')]
    public string $currencyCode;

    #[Required]
    public string $function;
}
