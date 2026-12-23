<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\CartDiscountValueAbsoluteDraftMoney;
use \CommercetoolsSDK\Enums\DiscountApplicationMode;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CartDiscountValueAbsoluteDraft extends DTO
{
    #[Required]
    public string $type;

    public DiscountApplicationMode $applicationMode;

    #[Required]
    public CartDiscountValueAbsoluteDraftMoney $money;
}
