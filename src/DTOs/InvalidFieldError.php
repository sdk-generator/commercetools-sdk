<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\NullableMixeds;
use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class InvalidFieldError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public string $message;

    public NullableMixeds $allowedValues;

    #[Required]
    public string $field;

    #[Required, NullableField]
    public mixed $invalidValue;
}
