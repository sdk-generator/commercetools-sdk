<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\RecurringOrderFailureError;
use \TypedArray\TypedCollection;

final class RecurringOrderFailedMessagePayloadErrors extends TypedCollection
{
    protected RecurringOrderFailureError $type;
}
