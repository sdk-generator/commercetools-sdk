<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\SearchFilterExpression\Filter;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SearchFilterExpression extends DTO
{
    #[Required]
    public Filter $filter;
}
