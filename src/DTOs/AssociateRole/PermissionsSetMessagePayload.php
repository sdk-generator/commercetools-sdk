<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\AssociateRole;

final class PermissionsSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'permissions',
        'type',
    ];

    /**
     * Permission assigned to the AssociateRole.
     */
    public \CommercetoolsSDK\Collections\PermissionEnumArray $permissions;
}
