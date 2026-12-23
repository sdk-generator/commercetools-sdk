<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CartSetShippingMethodTaxRateAction extends DTO
{
    #[Required]
    public string $action;

    public ExternalTaxRateDraft $externalTaxRate;

    public string $shippingKey;
}
