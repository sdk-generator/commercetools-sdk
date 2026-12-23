<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderSearchDateRangeExpression extends DTO
{
    #[Required]
    public OrderSearchDateRangeValue $range;
}
