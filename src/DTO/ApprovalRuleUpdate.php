<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\ApprovalRuleUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApprovalRuleUpdate extends DTO
{
    #[Required]
    public ApprovalRuleUpdateActions $actions;

    #[Required]
    public int $version;
}
