<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DiscountCodeNonApplicableError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public string $message;

    public string $discountCode;

    public string $discountCodeId;

    public string $reason;

    public string $validFrom;

    public string $validUntil;

    public string $validityCheckTime;
}
