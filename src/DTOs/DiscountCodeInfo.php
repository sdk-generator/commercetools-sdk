<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\DiscountCodeState;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DiscountCodeInfo extends DTO
{
    #[Required]
    public DiscountCodeReference $discountCode;

    #[Required]
    public DiscountCodeState $state;
}
