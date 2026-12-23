<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DiscountGroupIsActiveSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public bool $isActive;

    public bool $oldIsActive;
}
