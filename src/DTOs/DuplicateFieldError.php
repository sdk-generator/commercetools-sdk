<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class DuplicateFieldError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public string $message;

    #[Required, NullableField]
    public mixed $duplicateValue;

    #[Required]
    public string $field;
}
