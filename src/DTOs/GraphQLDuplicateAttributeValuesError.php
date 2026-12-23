<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{GraphQLDuplicateAttributeValuesErrorAttributes, NullableMixedMap};
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
use \SDKRuntime\Models\DTO;

final class GraphQLDuplicateAttributeValuesError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public GraphQLDuplicateAttributeValuesErrorAttributes $attributes;

    #[AdditionalProperties]
    public NullableMixedMap $additionalProperties;
}
