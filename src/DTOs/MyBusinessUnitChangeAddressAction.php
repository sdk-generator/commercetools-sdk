<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MyBusinessUnitChangeAddressAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public BaseAddress $address;

    public string $addressId;

    public string $addressKey;
}
