<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\SubscriptionSetMessagesActionMessages;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SubscriptionSetMessagesAction extends DTO
{
    #[Required]
    public string $action;

    public SubscriptionSetMessagesActionMessages $messages;
}
