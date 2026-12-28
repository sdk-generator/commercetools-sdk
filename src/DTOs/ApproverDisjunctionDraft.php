<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\RuleApproverDraftArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ApproverDisjunctionDraft extends DTO
{
    #[Required, Length(min: 1)]
    public RuleApproverDraftArray $or;
}
