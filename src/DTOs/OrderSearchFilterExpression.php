<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\OrderSearchFilterExpressionFilter;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderSearchFilterExpression extends DTO
{
    #[Required]
    public OrderSearchFilterExpressionFilter $filter;
}
