<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderSearchExistsExpression extends DTO
{
    #[Required]
    public OrderSearchQueryExpressionValue $exists;
}
