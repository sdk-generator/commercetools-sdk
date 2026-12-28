<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\ChangeSubscriptionResourceTypeId;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ChangeSubscription extends DTO
{
    #[Required]
    public ChangeSubscriptionResourceTypeId $resourceTypeId;
}
