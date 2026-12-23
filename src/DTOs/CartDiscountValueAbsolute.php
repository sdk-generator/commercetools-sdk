<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\CartDiscountValueAbsoluteMoney;
use \CommercetoolsSDK\Enums\DiscountApplicationMode;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CartDiscountValueAbsolute extends DTO
{
    #[Required]
    public string $type;

    public DiscountApplicationMode $applicationMode;

    #[Required]
    public CartDiscountValueAbsoluteMoney $money;
}
