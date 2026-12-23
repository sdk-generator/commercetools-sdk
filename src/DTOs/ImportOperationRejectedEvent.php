<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\{EventType, ResourceType};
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
    public ResourceType $resourceType;

    #[Required]
    public EventType $type;
}
