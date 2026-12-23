<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Enums\BusinessUnitApprovalRuleMode;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BusinessUnitAssociateModeChangedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public BusinessUnitApprovalRuleMode $associateMode;

    #[Required]
    public BusinessUnitApprovalRuleMode $oldAssociateMode;
}
