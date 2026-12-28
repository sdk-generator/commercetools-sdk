<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \stdClass;
use \CommercetoolsSDK\Collections\{ExtensionErrorArray, LocalizedString};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ExtensionUpdateActionsFailedError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public string $message;

    #[Required]
    public ExtensionErrorArray $extensionErrors;

    public stdClass $extensionExtraInfo;

    public LocalizedString $localizedMessage;
}
