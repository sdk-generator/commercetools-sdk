<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CustomerCreatePasswordResetToken extends DTO
{
    #[Required]
    public string $email;

    public bool $invalidateOlderTokens;

    public int $ttlMinutes;
}
