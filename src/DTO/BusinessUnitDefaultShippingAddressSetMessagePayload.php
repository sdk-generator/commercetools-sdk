<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BusinessUnitDefaultShippingAddressSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public Address $address;
}
