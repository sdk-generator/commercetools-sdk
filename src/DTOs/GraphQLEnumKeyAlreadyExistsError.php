<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\NullableMixedMap;
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
use \SDKRuntime\Models\DTO;

final class GraphQLEnumKeyAlreadyExistsError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public string $conflictingAttributeName;

    #[Required]
    public string $conflictingEnumKey;

    #[AdditionalProperties]
    public NullableMixedMap $additionalProperties;
}
