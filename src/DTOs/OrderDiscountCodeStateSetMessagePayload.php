<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\DiscountCodeState;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderDiscountCodeStateSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public DiscountCodeReference $discountCode;

    public DiscountCodeState $oldState;

    #[Required]
    public DiscountCodeState $state;
}
