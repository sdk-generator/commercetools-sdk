<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\{EventSubscriptionResourceTypeId, EventType};
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class Event extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required]
    public string $id;

    #[Wire('notificationType')]
    public const string NOTIFICATIONTYPE = 'Event';

    #[Required]
    public EventSubscriptionResourceTypeId $resourceType;

    #[Required]
    public EventType $type;
}
