<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \stdClass;
use \CommercetoolsSDK\Enums\EventType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class EventDeliveryPayload extends DTO
{
    #[Required]
    public string $notificationType;

    #[Required]
    public string $createdAt;

    #[Required]
    public stdClass $data;

    #[Required]
    public string $id;

    #[Required]
    public string $resourceType;

    #[Required]
    public EventType $type;
}
