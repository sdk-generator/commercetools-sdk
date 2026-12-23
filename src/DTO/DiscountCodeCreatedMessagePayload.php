<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DiscountCodeCreatedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public DiscountCode $discountCode;
}
