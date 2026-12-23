<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\Enums\EventType;
use \TypedArray\TypedCollection;

final class EventSubscriptionTypes extends TypedCollection
{
    protected EventType $type;
}
