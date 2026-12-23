<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \stdClass;
use \CommercetoolsSDK\Collections\{GraphQLExtensionBadResponseErrorExtensionErrors, LocalizedString, NullableMixedMap};
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
use \SDKRuntime\Models\DTO;

final class GraphQLExtensionBadResponseError extends DTO
{
    #[Required]
    public string $code;

    public string $extensionBody;

    #[Required]
    public GraphQLExtensionBadResponseErrorExtensionErrors $extensionErrors;

    public stdClass $extensionExtraInfo;

    #[Required]
    public string $extensionId;

    public string $extensionKey;

    public int $extensionStatusCode;

    public LocalizedString $localizedMessage;

    #[AdditionalProperties]
    public NullableMixedMap $additionalProperties;
}
