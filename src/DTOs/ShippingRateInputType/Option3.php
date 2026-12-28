<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\ShippingRateInputType;

use \CommercetoolsSDK\Enums\ShippingRateTierType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Option3 extends DTO
{
    #[Required]
    public ShippingRateTierType $type;
}
