<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Enums\DiscountApplicationMode;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CartDiscountValueRelativeDraft extends DTO
{
    #[Required]
    public string $type;

    public DiscountApplicationMode $applicationMode;

    #[Required]
    public int $permyriad;
}
