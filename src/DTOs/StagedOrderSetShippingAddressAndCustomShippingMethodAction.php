<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StagedOrderSetShippingAddressAndCustomShippingMethodAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public BaseAddress $address;

    public CustomFieldsDraft $custom;

    public ExternalTaxRateDraft $externalTaxRate;

    #[Required]
    public string $shippingMethodName;

    #[Required]
    public ShippingRateDraft $shippingRate;

    public TaxCategoryResourceIdentifier $taxCategory;
}
