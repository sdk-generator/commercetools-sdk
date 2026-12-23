<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\SearchAndExpressionAnd;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SearchAndExpression extends DTO
{
    #[Required]
    public SearchAndExpressionAnd $and;
}
