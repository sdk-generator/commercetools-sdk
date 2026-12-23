<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\NullableMixedMap;
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
use \SDKRuntime\Models\DTO;

final class InvalidItemShippingDetailsError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public string $message;

    #[Required]
    public string $itemId;

    #[Required]
    public string $subject;

    #[AdditionalProperties]
    public NullableMixedMap $additionalProperties;
}
