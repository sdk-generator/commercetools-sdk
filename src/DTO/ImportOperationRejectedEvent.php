<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Enums\{EventSubscriptionResourceTypeId, EventType};
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class ImportOperationRejectedEvent extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required]
    public ImportOperationRejectedEventData $data;

    #[Required]
    public string $id;

    #[Wire('notificationType')]
    public const string NOTIFICATIONTYPE = 'Event';

    #[Required]
    public EventSubscriptionResourceTypeId $resourceType;

    #[Required]
    public EventType $type;
}
