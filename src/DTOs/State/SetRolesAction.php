<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\State;

final class SetRolesAction extends \CommercetoolsSDK\DTOs\State\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'roles',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Value to set.
     * If the new value is the same as the current value, an [InvalidOperation](ctp:api:type:InvalidOperationError) error is returned.
     * If a specified role is not applicable to the State's `type`, an [InvalidOperation](ctp:api:type:InvalidOperationError) error is returned.
     *
     * Set to an empty array to remove any existing value.
     */
    public \CommercetoolsSDK\Collections\Role\StateEnumArray $roles;
}
