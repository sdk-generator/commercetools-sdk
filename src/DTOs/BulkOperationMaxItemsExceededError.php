<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class BulkOperationMaxItemsExceededError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public string $message;

    #[Required, Format('int32')]
    public int $limit;

    #[Required, Format('int32')]
    public int $provided;
}
