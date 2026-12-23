<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\NullableMixedMap;
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
use \SDKRuntime\Models\DTO;

final class AttributeDefinitionAlreadyExistsError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public string $message;

    #[Required]
    public string $conflictingAttributeName;

    #[Required]
    public string $conflictingProductTypeId;

    #[Required]
    public string $conflictingProductTypeName;

    #[AdditionalProperties]
    public NullableMixedMap $additionalProperties;
}
