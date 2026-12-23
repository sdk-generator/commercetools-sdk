<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\DiscountedLineItemPriceDraftIncludedDiscounts;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DiscountedLineItemPriceDraft extends DTO
{
    #[Required]
    public DiscountedLineItemPriceDraftIncludedDiscounts $includedDiscounts;

    #[Required]
    public Money $value;
}
