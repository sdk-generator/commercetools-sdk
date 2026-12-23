<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\CartSetDirectDiscountsActionDiscounts;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CartSetDirectDiscountsAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public CartSetDirectDiscountsActionDiscounts $discounts;
}
