<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Channel;

final class SetRolesAction extends \CommercetoolsSDK\DTOs\Channel\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'roles',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Value to set. If set to an empty array, an [InvalidOperation](ctp:api:type:InvalidOperationError) error is returned.
     *
     *  If the new value is the same as the current value, an [InvalidOperation](ctp:api:type:InvalidOperationError) error is returned.
     */
    public \CommercetoolsSDK\Collections\Role\ChannelEnumArray $roles;
}
