<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ShippingInfoDeliveries;
use \CommercetoolsSDK\Enums\ShippingMethodState;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ShippingInfo extends DTO
{
    public ShippingInfoDeliveries $deliveries;

    public DiscountedLineItemPrice $discountedPrice;

    public EstimatedDelivery $estimatedDelivery;

    #[Required]
    public CentPrecisionMoney $price;

    public ShippingMethodReference $shippingMethod;

    #[Required]
    public string $shippingMethodName;

    #[Required]
    public ShippingMethodState $shippingMethodState;

    #[Required]
    public ShippingRate $shippingRate;

    public TaxCategoryReference $taxCategory;

    public TaxRate $taxRate;

    public TaxedItemPrice $taxedPrice;
}
