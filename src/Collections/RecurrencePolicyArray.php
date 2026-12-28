<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\RecurrencePolicy;
use \TypedArray\TypedCollection;

final class RecurrencePolicyArray extends TypedCollection
{
    protected RecurrencePolicy $type;
}
