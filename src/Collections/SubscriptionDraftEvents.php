<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\EventSubscription;
use \TypedArray\TypedCollection;

final class SubscriptionDraftEvents extends TypedCollection
{
    protected EventSubscription $type;
}
