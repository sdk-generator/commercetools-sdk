<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ShippingMethodUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ShippingMethodUpdate extends DTO
{
    #[Required]
    public ShippingMethodUpdateActions $actions;

    #[Required]
    public int $version;
}
