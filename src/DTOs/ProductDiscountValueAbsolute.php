<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\CentPrecisionMoneyArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductDiscountValueAbsolute extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public CentPrecisionMoneyArray $money;
}
