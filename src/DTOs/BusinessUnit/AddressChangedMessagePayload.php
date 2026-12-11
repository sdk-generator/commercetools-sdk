<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\BusinessUnit;

final class AddressChangedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'address',
        'addressRoles',
        'type',
    ];

    public \CommercetoolsSDK\DTOs\Address $address;
    /**
     * Indicates if the address was used for shipping or billing purposes.
     */
    public \CommercetoolsSDK\Collections\AddressRoleEnumArray $addressRoles;
}
