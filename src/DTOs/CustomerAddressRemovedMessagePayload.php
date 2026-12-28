<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\CustomerAddressRemovedMessagePayload\AddressRoles;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CustomerAddressRemovedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public Address $address;

    #[Required]
    public AddressRoles $addressRoles;
}
