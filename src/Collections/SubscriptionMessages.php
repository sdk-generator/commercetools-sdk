<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\MessageSubscription;
use \TypedArray\TypedCollection;

final class SubscriptionMessages extends TypedCollection
{
    protected MessageSubscription $type;
}
