<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{DuplicateAttributeValuesErrorAttributes, NullableMixedMap};
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
use \SDKRuntime\Models\DTO;

final class DuplicateAttributeValuesError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public string $message;

    #[Required]
    public DuplicateAttributeValuesErrorAttributes $attributes;

    #[AdditionalProperties]
    public NullableMixedMap $additionalProperties;
}
