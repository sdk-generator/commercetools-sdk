<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\NullableMixedMap;
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
use \SDKRuntime\Models\DTO;

final class GraphQLAttributeNameDoesNotExistError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public string $invalidAttributeName;

    #[AdditionalProperties]
    public NullableMixedMap $additionalProperties;
}
