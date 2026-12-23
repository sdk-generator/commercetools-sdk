<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\NullableMixedMap;
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
use \SDKRuntime\Models\DTO;

final class LineItemQuantityAboveLimitError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public string $message;

    public string $lineItem;

    #[Required]
    public int $maxCartQuantity;

    #[Required]
    public int $quantity;

    #[AdditionalProperties]
    public NullableMixedMap $additionalProperties;
}
