<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\ChangeSubscription;
use \TypedArray\TypedCollection;

final class SubscriptionSetChangesActionChanges extends TypedCollection
{
    protected ChangeSubscription $type;
}
