<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    ApprovalFlowApprovals, ApprovalFlowCurrentTierPendingApprovers, ApprovalFlowEligibleApprovers,
    ApprovalFlowPendingApprovers, ApprovalFlowRules
};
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
    public ApprovalFlowApprovals $approvals;

    #[Required]
    public BusinessUnitKeyReference $businessUnit;

    public CreatedBy $createdBy;

    #[Required]
    public ApprovalFlowCurrentTierPendingApprovers $currentTierPendingApprovers;

    public CustomFields $custom;

    #[Required]
    public ApprovalFlowEligibleApprovers $eligibleApprovers;

    public LastModifiedBy $lastModifiedBy;

    #[Required]
    public OrderReference $order;

    #[Required]
    public ApprovalFlowPendingApprovers $pendingApprovers;

    public ApprovalFlowRejection $rejection;

    #[Required]
    public ApprovalFlowRules $rules;

    #[Required]
    public ApprovalFlowStatus $status;
}
