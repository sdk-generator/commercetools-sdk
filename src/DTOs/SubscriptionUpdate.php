<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\SubscriptionUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SubscriptionUpdate extends DTO
{
    #[Required]
    public SubscriptionUpdateActions $actions;

    #[Required]
    public int $version;
}
