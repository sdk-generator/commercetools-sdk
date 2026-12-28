<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{ApprovalFlowApprovalArray, ApprovalRuleArray, RuleApproverArray};
use \CommercetoolsSDK\Enums\ApprovalFlowStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApprovalFlow extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required]
    public string $id;

    #[Required]
    public string $lastModifiedAt;

    #[Required]
    public int $version;

    #[Required]
    public ApprovalFlowApprovalArray $approvals;

    #[Required]
    public BusinessUnitKeyReference $businessUnit;

    public CreatedBy $createdBy;

    #[Required]
    public RuleApproverArray $currentTierPendingApprovers;

    public CustomFields $custom;

    #[Required]
    public RuleApproverArray $eligibleApprovers;

    public LastModifiedBy $lastModifiedBy;

    #[Required]
    public OrderReference $order;

    #[Required]
    public RuleApproverArray $pendingApprovers;

    public ApprovalFlowRejection $rejection;

    #[Required]
    public ApprovalRuleArray $rules;

    #[Required]
    public ApprovalFlowStatus $status;
}
