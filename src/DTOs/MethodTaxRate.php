<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MethodTaxRate extends DTO
{
    #[Required]
    public string $shippingMethodKey;

    public TaxRate $taxRate;
}
