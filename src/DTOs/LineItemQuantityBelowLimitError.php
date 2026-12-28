<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class LineItemQuantityBelowLimitError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public string $message;

    public string $lineItem;

    #[Required]
    public int $minCartQuantity;

    #[Required]
    public int $quantity;
}
