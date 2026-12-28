<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\CartDiscountValueFixedApplicationMode;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CartDiscountValueRelativeDraft extends DTO
{
    #[Required]
    public string $type;

    public CartDiscountValueFixedApplicationMode $applicationMode;

    #[Required]
    public int $permyriad;
}
