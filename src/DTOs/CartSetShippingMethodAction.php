<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CartSetShippingMethodAction extends DTO
{
    #[Required]
    public string $action;

    public EstimatedDelivery $estimatedDelivery;

    public ExternalTaxRateDraft $externalTaxRate;

    public ShippingMethodResourceIdentifier $shippingMethod;
}
