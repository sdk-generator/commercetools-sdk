<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \stdClass;
use \CommercetoolsSDK\Collections\{ExtensionBadResponseErrorExtensionErrors, LocalizedString, NullableMixedMap};
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
use \SDKRuntime\Models\DTO;

final class ExtensionBadResponseError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public string $message;

    public string $extensionBody;

    #[Required]
    public ExtensionBadResponseErrorExtensionErrors $extensionErrors;

    public stdClass $extensionExtraInfo;

    #[Required]
    public string $extensionId;

    public string $extensionKey;

    public int $extensionStatusCode;

    public LocalizedString $localizedMessage;

    #[AdditionalProperties]
    public NullableMixedMap $additionalProperties;
}
