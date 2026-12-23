<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\NullableMixedMap;
use \SDKRuntime\Attributes\{AdditionalProperties, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class RecurringOrderFailureError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public string $message;

    #[Required, NullableField]
    public mixed $details;

    #[AdditionalProperties]
    public NullableMixedMap $additionalProperties;
}
