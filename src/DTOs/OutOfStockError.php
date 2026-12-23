<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{NullableMixedMap, Strings};
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
use \SDKRuntime\Models\DTO;

final class OutOfStockError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public string $message;

    #[Required]
    public Strings $lineItems;

    #[Required]
    public Strings $skus;

    #[AdditionalProperties]
    public NullableMixedMap $additionalProperties;
}
