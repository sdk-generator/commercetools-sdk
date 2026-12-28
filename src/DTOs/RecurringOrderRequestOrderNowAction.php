<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class RecurringOrderRequestOrderNowAction extends DTO
{
    #[Required]
    public string $action;

    #[Length(max: 256)]
    public string $reason;
}
