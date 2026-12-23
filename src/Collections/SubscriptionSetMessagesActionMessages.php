<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\MessageSubscription;
use \TypedArray\TypedCollection;

final class SubscriptionSetMessagesActionMessages extends TypedCollection
{
    protected MessageSubscription $type;
}
