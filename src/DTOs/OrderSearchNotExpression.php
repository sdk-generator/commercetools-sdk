<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\OrderSearchNotExpressionNot;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderSearchNotExpression extends DTO
{
    #[Required]
    public OrderSearchNotExpressionNot $not;
}
