<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StagedOrderSetItemShippingAddressCustomFieldAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public string $addressKey;

    #[Required]
    public string $name;

    public mixed $value;
}
