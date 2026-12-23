<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\NullableMixedMap;
use \SDKRuntime\Attributes\{AdditionalProperties, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class GraphQLRecurringOrderFailureError extends DTO
{
    #[Required]
    public string $code;

    #[Required, NullableField]
    public mixed $details;

    #[AdditionalProperties]
    public NullableMixedMap $additionalProperties;
}
