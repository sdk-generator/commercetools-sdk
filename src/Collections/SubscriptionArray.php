<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\Subscription;
use \TypedArray\TypedCollection;

final class SubscriptionArray extends TypedCollection
{
    protected Subscription $type;
}
