<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Indicates whether the [Approval Flow](ctp:api:type:ApprovalFlow) is under review, approved, or rejected.
 *
 * Used by:
 * - ApprovalFlow.Status
 * - ApprovalFlowStatus
 */
enum FlowStatusEnum: string
{
    case Approved = 'Approved';
    case Pending = 'Pending';
    case Rejected = 'Rejected';
}
