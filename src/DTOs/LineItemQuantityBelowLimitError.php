<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\NullableMixedMap;
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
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

    #[AdditionalProperties]
    public NullableMixedMap $additionalProperties;
}
