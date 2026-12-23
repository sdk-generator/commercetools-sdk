<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\CartDiscountValueRelativeApplicationMode;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CartDiscountValueRelative extends DTO
{
    #[Required]
    public string $type;

    public CartDiscountValueRelativeApplicationMode $applicationMode;

    #[Required]
    public int $permyriad;
}
