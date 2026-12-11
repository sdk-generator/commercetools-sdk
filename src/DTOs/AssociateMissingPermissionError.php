<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class AssociateMissingPermissionError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'associate',
        'businessUnit',
        'code',
        'message',
        'permissions',
    ];

    public \CommercetoolsSDK\DTOs\Customer\ResourceIdentifier $associate;
    public \CommercetoolsSDK\DTOs\Customer\ResourceIdentifier $associateOnBehalf;
    public \CommercetoolsSDK\DTOs\BusinessUnit\ResourceIdentifier $businessUnit;
    /**
     * The Permissions that the [Associate](ctp:api:type:Associate) performing the action lacks. At least one of these Permissions is needed.
     */
    public \CommercetoolsSDK\Collections\PermissionEnumArray $permissions;
}
