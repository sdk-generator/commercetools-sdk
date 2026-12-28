<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MyBusinessUnitSetAddressCustomFieldAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public string $addressId;

    #[Required]
    public string $name;

    public mixed $value;
}
