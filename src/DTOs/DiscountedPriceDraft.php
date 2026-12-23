<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DiscountedPriceDraft extends DTO
{
    #[Required]
    public ProductDiscountReference $discount;

    #[Required]
    public Money $value;
}
