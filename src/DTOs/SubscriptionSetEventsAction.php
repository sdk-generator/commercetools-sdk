<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\SubscriptionSetEventsActionEvents;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SubscriptionSetEventsAction extends DTO
{
    #[Required]
    public string $action;

    public SubscriptionSetEventsActionEvents $events;
}
