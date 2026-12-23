<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\SubscriptionSetChangesActionChanges;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SubscriptionSetChangesAction extends DTO
{
    #[Required]
    public string $action;

    public SubscriptionSetChangesActionChanges $changes;
}
