<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\SearchFilterExpressionFilter;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SearchFilterExpression extends DTO
{
    #[Required]
    public SearchFilterExpressionFilter $filter;
}
