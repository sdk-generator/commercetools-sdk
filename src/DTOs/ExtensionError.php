<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ExtensionError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public string $extensionId;

    public string $extensionKey;

    #[Required]
    public string $message;
}
