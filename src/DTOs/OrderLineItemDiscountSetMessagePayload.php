<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    OrderLineItemDiscountSetMessagePayloadDiscountedPricePerQuantity,
    OrderLineItemDiscountSetMessagePayloadTaxedPricePortions
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderLineItemDiscountSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public OrderLineItemDiscountSetMessagePayloadDiscountedPricePerQuantity $discountedPricePerQuantity;

    #[Required]
    public string $lineItemId;

    public string $lineItemKey;

    public TaxedItemPrice $taxedPrice;

    #[Required]
    public OrderLineItemDiscountSetMessagePayloadTaxedPricePortions $taxedPricePortions;

    #[Required]
    public CentPrecisionMoney $totalPrice;
}
