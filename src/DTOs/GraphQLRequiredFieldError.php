<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\NullableMixedMap;
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
use \SDKRuntime\Models\DTO;

final class GraphQLRequiredFieldError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public string $field;

    #[AdditionalProperties]
    public NullableMixedMap $additionalProperties;
}
