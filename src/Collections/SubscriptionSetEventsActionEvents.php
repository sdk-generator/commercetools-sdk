<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\EventSubscription;
use \TypedArray\TypedCollection;

final class SubscriptionSetEventsActionEvents extends TypedCollection
{
    protected EventSubscription $type;
}
