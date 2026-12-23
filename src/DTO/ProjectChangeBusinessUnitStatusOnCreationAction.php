<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Enums\ApprovalRuleStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProjectChangeBusinessUnitStatusOnCreationAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public ApprovalRuleStatus $status;
}
