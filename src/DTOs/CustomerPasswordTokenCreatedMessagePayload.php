<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CustomerPasswordTokenCreatedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public string $customerId;

    #[Required]
    public string $expiresAt;

    #[Required]
    public bool $invalidateOlderTokens;

    public string $value;
}
