<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\AuthErrorResponseErrors;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AuthErrorResponse extends DTO
{
    #[Required]
    public string $error;

    public string $error_description;

    #[Required]
    public AuthErrorResponseErrors $errors;

    #[Required]
    public string $message;

    #[Required]
    public int $statusCode;
}
