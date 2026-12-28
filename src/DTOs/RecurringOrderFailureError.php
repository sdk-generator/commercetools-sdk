<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class RecurringOrderFailureError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public string $message;

    #[Required, NullableField]
    public mixed $details;
}
