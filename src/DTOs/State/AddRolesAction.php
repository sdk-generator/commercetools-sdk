<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\State;

final class AddRolesAction extends \CommercetoolsSDK\DTOs\State\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'roles',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Value to append to the array.
     *
     * If the specified roles are already present, an [InvalidOperation](ctp:api:type:InvalidOperationError) error is returned.
     *
     * If a specified role is not applicable to the State's `type`, an [InvalidOperation](ctp:api:type:InvalidOperationError) error is returned.
     */
    public \CommercetoolsSDK\Collections\Role\StateEnumArray $roles;
}
