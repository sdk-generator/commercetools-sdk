<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{NullableMixedMap, NullableMixeds};
use \SDKRuntime\Attributes\{AdditionalProperties, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class GraphQLInvalidFieldError extends DTO
{
    #[Required]
    public string $code;

    public NullableMixeds $allowedValues;

    #[Required]
    public string $field;

    #[Required, NullableField]
    public mixed $invalidValue;

    #[AdditionalProperties]
    public NullableMixedMap $additionalProperties;
}
