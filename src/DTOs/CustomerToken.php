<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CustomerToken extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required]
    public string $customerId;

    #[Required]
    public string $expiresAt;

    #[Required]
    public string $id;

    #[Required]
    public bool $invalidateOlderTokens;

    public string $lastModifiedAt;

    #[Required]
    public string $value;
}
