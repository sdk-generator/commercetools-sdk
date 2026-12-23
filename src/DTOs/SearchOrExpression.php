<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\SearchOrExpressionOr;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SearchOrExpression extends DTO
{
    #[Required]
    public SearchOrExpressionOr $or;
}
