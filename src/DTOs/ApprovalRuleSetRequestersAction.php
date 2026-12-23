<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ApprovalRuleSetRequestersActionRequesters;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApprovalRuleSetRequestersAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public ApprovalRuleSetRequestersActionRequesters $requesters;
}
