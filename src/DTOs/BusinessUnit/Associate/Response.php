<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\BusinessUnit\Associate;

/**
 * Information about all roles and permissions of an Associate in a [BusinessUnit](ctp:api:type:BusinessUnit).
 */
final class Response extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'associateRoles',
        'customer',
        'inheritedAssociateRoles',
        'permissions',
    ];

    /**
     * Roles assigned to Associates in the Business Unit.
     */
    public \CommercetoolsSDK\Collections\AssociateRoleArray $associateRoles;
    public \CommercetoolsSDK\DTOs\Customer\Reference $customer;
    /**
     * Roles inherited by Associates from the parent Business Unit.
     */
    public \CommercetoolsSDK\Collections\AssociateRoleArray $inheritedAssociateRoles;
    /**
     * Permissions the Associate has in the Business Unit.
     */
    public \CommercetoolsSDK\Collections\PermissionEnumArray $permissions;
}
