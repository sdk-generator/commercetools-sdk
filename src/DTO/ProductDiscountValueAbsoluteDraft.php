<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\ProductDiscountValueAbsoluteDraftMoney;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductDiscountValueAbsoluteDraft extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public ProductDiscountValueAbsoluteDraftMoney $money;
}
