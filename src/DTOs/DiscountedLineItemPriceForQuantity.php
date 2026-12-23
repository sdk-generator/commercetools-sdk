<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DiscountedLineItemPriceForQuantity extends DTO
{
    #[Required]
    public DiscountedLineItemPrice $discountedPrice;

    #[Required]
    public int $quantity;
}
