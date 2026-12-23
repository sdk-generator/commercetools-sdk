<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ShippingInfoImportDraftDeliveries;
use \CommercetoolsSDK\Enums\ShippingInfoImportDraftShippingMethodState;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ShippingInfoImportDraft extends DTO
{
    public ShippingInfoImportDraftDeliveries $deliveries;

    public DiscountedLineItemPriceDraft $discountedPrice;

    #[Required]
    public Money $price;

    public ShippingMethodResourceIdentifier $shippingMethod;

    #[Required]
    public string $shippingMethodName;

    public ShippingInfoImportDraftShippingMethodState $shippingMethodState;

    #[Required]
    public ShippingRateDraft $shippingRate;

    public TaxCategoryResourceIdentifier $taxCategory;

    public TaxRate $taxRate;

    public TaxedPriceDraft $taxedPrice;
}
