<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\State;

final class RemoveRolesAction extends \CommercetoolsSDK\DTOs\State\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'roles',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Roles to remove from the State.
     *
     * If none of the specified roles are already present, an [InvalidOperation](ctp:api:type:InvalidOperationError) error is returned.
     */
    public \CommercetoolsSDK\Collections\Role\StateEnumArray $roles;
}
