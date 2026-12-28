<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\RuleApproverArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ApproverDisjunction extends DTO
{
    #[Required, Length(min: 1)]
    public RuleApproverArray $or;
}
