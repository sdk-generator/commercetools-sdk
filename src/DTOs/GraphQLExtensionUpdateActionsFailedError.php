<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \stdClass;
use \CommercetoolsSDK\Collections\{
    GraphQLExtensionUpdateActionsFailedErrorExtensionErrors, LocalizedString, NullableMixedMap
};
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
use \SDKRuntime\Models\DTO;

final class GraphQLExtensionUpdateActionsFailedError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public GraphQLExtensionUpdateActionsFailedErrorExtensionErrors $extensionErrors;

    public stdClass $extensionExtraInfo;

    public LocalizedString $localizedMessage;

    #[AdditionalProperties]
    public NullableMixedMap $additionalProperties;
}
