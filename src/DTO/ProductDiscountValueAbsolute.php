<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\ProductDiscountValueAbsoluteMoney;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductDiscountValueAbsolute extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public ProductDiscountValueAbsoluteMoney $money;
}
