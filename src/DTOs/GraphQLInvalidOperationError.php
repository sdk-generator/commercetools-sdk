<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GraphQLInvalidOperationError extends DTO
{
    #[Required]
    public string $code;
}
