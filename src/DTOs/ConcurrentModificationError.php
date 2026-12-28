<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ConcurrentModificationError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public string $message;

    public int $currentVersion;
}
