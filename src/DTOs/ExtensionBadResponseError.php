<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \stdClass;
use \CommercetoolsSDK\Collections\{ExtensionErrorArray, LocalizedString};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ExtensionBadResponseError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public string $message;

    public string $extensionBody;

    #[Required]
    public ExtensionErrorArray $extensionErrors;

    public stdClass $extensionExtraInfo;

    #[Required]
    public string $extensionId;

    public string $extensionKey;

    public int $extensionStatusCode;

    public LocalizedString $localizedMessage;
}
