<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\AssociateRole;

final class SetPermissionsAction extends \CommercetoolsSDK\DTOs\AssociateRole\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Overrides the current list of Permissions for the AssociateRole.
     */
    public \CommercetoolsSDK\Collections\PermissionEnumArray $permissions;
}
