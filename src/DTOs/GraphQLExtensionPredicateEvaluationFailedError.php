<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\NullableMixedMap;
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
use \SDKRuntime\Models\DTO;

final class GraphQLExtensionPredicateEvaluationFailedError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public ErrorByExtension $errorByExtension;

    #[AdditionalProperties]
    public NullableMixedMap $additionalProperties;
}
