<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Determines whether an [AssociateRoleAssignment](ctp:api:type:AssociateRoleAssignment) can be inherited by child Business Units.
 *
 * Used by:
 * - AssociateRoleAssignment.Inheritance
 * - AssociateRoleAssignmentDraft.Inheritance
 * - AssociateRoleInheritanceMode
 * - McpServerDraft.State
 * - McpServerState
 */
enum InheritanceModeEnum: string
{
    case Disabled = 'Disabled';
    case Enabled = 'Enabled';
}
