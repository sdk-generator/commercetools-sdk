<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\BusinessUnitAddressRemovedMessagePayload\AddressRoles;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BusinessUnitAddressRemovedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public Address $address;

    #[Required]
    public AddressRoles $addressRoles;
}
