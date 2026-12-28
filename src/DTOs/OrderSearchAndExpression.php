<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\OrderSearchAndExpression\AndModel;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderSearchAndExpression extends DTO
{
    #[Required]
    public AndModel $and;
}
