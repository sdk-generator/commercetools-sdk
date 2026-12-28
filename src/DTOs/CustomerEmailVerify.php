<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CustomerEmailVerify extends DTO
{
    #[Required]
    public string $tokenValue;

    public int $version;
}
