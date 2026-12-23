<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \stdClass;
use \CommercetoolsSDK\Collections\{ExtensionUpdateActionsFailedErrorExtensionErrors, LocalizedString, NullableMixedMap};
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
use \SDKRuntime\Models\DTO;

final class ExtensionUpdateActionsFailedError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public string $message;

    #[Required]
    public ExtensionUpdateActionsFailedErrorExtensionErrors $extensionErrors;

    public stdClass $extensionExtraInfo;

    public LocalizedString $localizedMessage;

    #[AdditionalProperties]
    public NullableMixedMap $additionalProperties;
}
