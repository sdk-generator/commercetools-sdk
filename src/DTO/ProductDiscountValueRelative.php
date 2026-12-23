<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductDiscountValueRelative extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public int $permyriad;
}
