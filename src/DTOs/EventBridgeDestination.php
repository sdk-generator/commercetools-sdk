<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class EventBridgeDestination extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public string $accountId;

    #[Required]
    public string $region;

    #[Required]
    public string $source;
}
