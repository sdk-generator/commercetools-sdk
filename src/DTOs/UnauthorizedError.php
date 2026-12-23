<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{NullableMixedMap, Strings};
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
use \SDKRuntime\Models\DTO;

final class UnauthorizedError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public string $message;

    public Strings $storesWithoutPermission;

    #[AdditionalProperties]
    public NullableMixedMap $additionalProperties;
}
