<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\SearchNotExpressionNot;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SearchNotExpression extends DTO
{
    #[Required]
    public SearchNotExpressionNot $not;
}
