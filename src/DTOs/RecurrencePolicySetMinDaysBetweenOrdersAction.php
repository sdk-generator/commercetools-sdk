<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class RecurrencePolicySetMinDaysBetweenOrdersAction extends DTO
{
    #[Required]
    public string $action;

    #[Format('int32'), Range(min: 1)]
    public int $minDaysBetweenOrders;
}
