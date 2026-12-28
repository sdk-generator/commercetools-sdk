<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\Strings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PriceChangedError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public string $message;

    #[Required]
    public Strings $lineItems;

    #[Required]
    public bool $shipping;
}
