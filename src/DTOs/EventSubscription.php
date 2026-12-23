<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\EventSubscriptionTypes;
use \CommercetoolsSDK\Enums\EventSubscriptionResourceTypeId;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class EventSubscription extends DTO
{
    #[Required]
    public EventSubscriptionResourceTypeId $resourceTypeId;

    public EventSubscriptionTypes $types;
}
