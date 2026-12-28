<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ChangeSubscriptionArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SubscriptionSetChangesAction extends DTO
{
    #[Required]
    public string $action;

    public ChangeSubscriptionArray $changes;
}
