<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\AssociateRole;

final class PermissionsSetMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'permissions',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Permission assigned to the AssociateRole.
     */
    public \CommercetoolsSDK\Collections\PermissionEnumArray $permissions;
}
