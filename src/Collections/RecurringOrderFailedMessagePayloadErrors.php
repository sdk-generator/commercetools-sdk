<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\RecurringOrderFailureError;
use \TypedArray\TypedCollection;

final class RecurringOrderFailedMessagePayloadErrors extends TypedCollection
{
    protected RecurringOrderFailureError $type;
}
