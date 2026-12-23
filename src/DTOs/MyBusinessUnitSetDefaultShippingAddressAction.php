<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MyBusinessUnitSetDefaultShippingAddressAction extends DTO
{
    #[Required]
    public string $action;

    public string $addressId;

    public string $addressKey;
}
