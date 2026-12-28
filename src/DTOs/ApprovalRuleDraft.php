<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\RuleRequesterDraftArray;
use \CommercetoolsSDK\Enums\ApprovalRuleStatus;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class ApprovalRuleDraft extends DTO
{
    #[Required]
    public ApproverHierarchyDraft $approvers;

    public string $description;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    #[Required]
    public string $name;

    #[Required]
    public string $predicate;

    #[Required, Length(min: 1)]
    public RuleRequesterDraftArray $requesters;

    #[Required]
    public ApprovalRuleStatus $status;
}
