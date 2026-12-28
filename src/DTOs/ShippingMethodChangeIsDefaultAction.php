<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ShippingMethodChangeIsDefaultAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public bool $isDefault;
}
