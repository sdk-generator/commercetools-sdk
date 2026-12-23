<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\NullableMixedMap;
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
use \SDKRuntime\Models\DTO;

final class GraphQLAgentShoppingListCreationFailedError extends DTO
{
    #[Required]
    public string $code;

    #[AdditionalProperties]
    public NullableMixedMap $additionalProperties;
}
