<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\RuleRequesterArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApprovalRuleRequestersSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public RuleRequesterArray $oldRequesters;

    #[Required]
    public RuleRequesterArray $requesters;
}
