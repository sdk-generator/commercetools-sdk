<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\OrderSearchAndExpressionAnd;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderSearchAndExpression extends DTO
{
    #[Required]
    public OrderSearchAndExpressionAnd $and;
}
