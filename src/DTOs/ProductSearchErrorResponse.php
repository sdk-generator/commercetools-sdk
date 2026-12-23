<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ErrorResponseErrors;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductSearchErrorResponse extends DTO
{
    public ErrorResponseErrors $errors;

    #[Required]
    public string $message;

    #[Required]
    public int $statusCode;
}
