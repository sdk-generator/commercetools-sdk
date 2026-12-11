<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Determines whether a Business Unit can inherit [Approval Rules](/projects/approval-rules) from a parent. Only Business Units of type `Division` can use `ExplicitAndFromParent`.
 *
 * Used by:
 * - BusinessUnitApprovalRuleMode
 * - BusinessUnitAssociateMode
 * - Company.ApprovalRuleMode
 * - Division.ApprovalRuleMode
 * - Division.AssociateMode
 * - DivisionDraft.ApprovalRuleMode
 * - DivisionDraft.AssociateMode
 */
enum ApprovalRuleModeEnum: string
{
    case Explicit = 'Explicit';
    case ExplicitAndFromParent = 'ExplicitAndFromParent';
}
