<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\OrderSearchOrExpressionOr;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderSearchOrExpression extends DTO
{
    #[Required]
    public OrderSearchOrExpressionOr $or;
}
