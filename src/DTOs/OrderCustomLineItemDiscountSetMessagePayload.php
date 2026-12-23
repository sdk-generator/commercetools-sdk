<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\OrderCustomLineItemDiscountSetMessagePayloadDiscountedPricePerQuantity;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderCustomLineItemDiscountSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public string $customLineItemId;

    public string $customLineItemKey;

    #[Required]
    public OrderCustomLineItemDiscountSetMessagePayloadDiscountedPricePerQuantity $discountedPricePerQuantity;

    public TaxedItemPrice $taxedPrice;
}
