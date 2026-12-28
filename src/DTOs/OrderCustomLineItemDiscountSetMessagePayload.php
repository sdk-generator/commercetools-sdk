<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\DiscountedLineItemPriceForQuantityArray;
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
    public DiscountedLineItemPriceForQuantityArray $discountedPricePerQuantity;

    public TaxedItemPrice $taxedPrice;
}
