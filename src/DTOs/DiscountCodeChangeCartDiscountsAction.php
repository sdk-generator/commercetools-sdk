<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\DiscountCodeChangeCartDiscountsActionCartDiscounts;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class DiscountCodeChangeCartDiscountsAction extends DTO
{
    #[Required]
    public string $action;

    #[Required, Items(min: 1, max: 10)]
    public DiscountCodeChangeCartDiscountsActionCartDiscounts $cartDiscounts;
}
