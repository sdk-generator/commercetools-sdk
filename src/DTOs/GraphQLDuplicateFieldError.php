<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\NullableMixedMap;
use \SDKRuntime\Attributes\{AdditionalProperties, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class GraphQLDuplicateFieldError extends DTO
{
    #[Required]
    public string $code;

    #[Required, NullableField]
    public mixed $duplicateValue;

    #[Required]
    public string $field;

    #[AdditionalProperties]
    public NullableMixedMap $additionalProperties;
}
