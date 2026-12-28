<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\RuleRequesterDraftArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApprovalRuleSetRequestersAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public RuleRequesterDraftArray $requesters;
}
