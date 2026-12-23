<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CartLock extends DTO
{
    #[Required]
    public string $clientId;

    #[Required]
    public string $createdAt;
}
