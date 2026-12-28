<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\Strings;
use \CommercetoolsSDK\Enums\MessageSubscriptionResourceTypeId;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MessageSubscription extends DTO
{
    #[Required]
    public MessageSubscriptionResourceTypeId $resourceTypeId;

    public Strings $types;
}
