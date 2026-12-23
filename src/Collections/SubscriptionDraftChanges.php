<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\ChangeSubscription;
use \TypedArray\TypedCollection;

final class SubscriptionDraftChanges extends TypedCollection
{
    protected ChangeSubscription $type;
}
