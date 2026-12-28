<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CustomerCreateEmailToken extends DTO
{
    #[Required]
    public string $id;

    public bool $invalidateOlderTokens;

    #[Required]
    public int $ttlMinutes;

    public int $version;
}
