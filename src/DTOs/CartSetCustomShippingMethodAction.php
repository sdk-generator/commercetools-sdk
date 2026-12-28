<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CartSetCustomShippingMethodAction extends DTO
{
    #[Required]
    public string $action;

    public CustomFieldsDraft $custom;

    public EstimatedDelivery $estimatedDelivery;

    public ExternalTaxRateDraft $externalTaxRate;

    #[Required]
    public string $shippingMethodName;

    #[Required]
    public ShippingRateDraft $shippingRate;

    public TaxCategoryResourceIdentifier $taxCategory;
}
