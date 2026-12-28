<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\DiscountedLineItemPortionDraftArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DiscountedLineItemPriceDraft extends DTO
{
    #[Required]
    public DiscountedLineItemPortionDraftArray $includedDiscounts;

    #[Required]
    public Money $value;
}
