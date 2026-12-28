<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\EventSubscription;

use \CommercetoolsSDK\Enums\EventType;
use \TypedArray\TypedCollection;

final class Types extends TypedCollection
{
    protected EventType $type;
}
