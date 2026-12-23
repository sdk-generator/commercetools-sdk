<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\CartDiscountValueFixedMoney;
use \CommercetoolsSDK\Enums\DiscountApplicationMode;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CartDiscountValueFixed extends DTO
{
    #[Required]
    public string $type;

    public DiscountApplicationMode $applicationMode;

    #[Required]
    public CartDiscountValueFixedMoney $money;
}
