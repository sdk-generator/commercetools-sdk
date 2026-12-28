<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MethodExternalTaxRateDraft extends DTO
{
    #[Required]
    public string $shippingMethodKey;

    public ExternalTaxRateDraft $taxRate;
}
