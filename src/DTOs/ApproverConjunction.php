<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ApproverConjunctionAnd;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class ApproverConjunction extends DTO
{
    #[Required, Items(min: 1)]
    public ApproverConjunctionAnd $and;
}
