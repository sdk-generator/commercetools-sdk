<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Indicates whether the Approval Rule should be matched against [Orders](ctp:api:type:Order) or not.
 *
 * Used by:
 * - ApprovalRuleStatus
 * - BusinessUnitConfiguration.MyBusinessUnitStatusOnCreation
 * - BusinessUnitConfigurationStatus
 * - BusinessUnitDraft.Status
 * - BusinessUnitStatus
 * - DivisionDraft.Status
 * - PaymentMethod.PaymentMethodStatus
 * - PaymentMethodDraft.PaymentMethodStatus
 * - PaymentMethodStatus
 */
enum RuleStatusEnum: string
{
    case Active = 'Active';
    case Inactive = 'Inactive';
}
