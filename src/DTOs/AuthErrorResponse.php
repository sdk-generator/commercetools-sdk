<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ErrorObjectArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AuthErrorResponse extends DTO
{
    #[Required]
    public string $error;

    public string $error_description;

    #[Required]
    public ErrorObjectArray $errors;

    #[Required]
    public string $message;

    #[Required]
    public int $statusCode;
}
