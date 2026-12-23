<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Money extends DTO
{
    #[Required]
    public int $centAmount;

    #[Required, Pattern('^[A-Z]{3}0?$')]
    public string $currencyCode;
}
