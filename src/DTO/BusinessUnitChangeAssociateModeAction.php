<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Enums\BusinessUnitApprovalRuleMode;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BusinessUnitChangeAssociateModeAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public BusinessUnitApprovalRuleMode $associateMode;

    #[Required]
    public bool $makeInheritedAssociatesExplicit;
}
