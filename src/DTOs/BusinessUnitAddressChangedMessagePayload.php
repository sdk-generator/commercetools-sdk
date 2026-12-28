<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\BusinessUnitAddressChangedMessagePayload\AddressRoles;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BusinessUnitAddressChangedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public Address $address;

    #[Required]
    public AddressRoles $addressRoles;
}
