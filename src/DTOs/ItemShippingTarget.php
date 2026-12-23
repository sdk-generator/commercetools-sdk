<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ItemShippingTarget extends DTO
{
    #[Required]
    public string $addressKey;

    #[Required]
    public int $quantity;

    public string $shippingMethodKey;
}
