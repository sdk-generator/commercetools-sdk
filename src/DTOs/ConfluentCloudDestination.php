<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\Acks;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ConfluentCloudDestination extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public Acks $acks;

    #[Required]
    public string $apiKey;

    #[Required]
    public string $apiSecret;

    #[Required]
    public string $bootstrapServer;

    public string $key;

    #[Required]
    public string $topic;
}
