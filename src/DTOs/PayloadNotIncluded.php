<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PayloadNotIncluded extends DTO
{
    #[Required]
    public string $payloadType;

    #[Required]
    public string $reason;
}
