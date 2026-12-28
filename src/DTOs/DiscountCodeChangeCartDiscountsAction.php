<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\CartDiscountResourceIdentifierArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class DiscountCodeChangeCartDiscountsAction extends DTO
{
    #[Required]
    public string $action;

    #[Required, Length(min: 1, max: 10)]
    public CartDiscountResourceIdentifierArray $cartDiscounts;
}
