<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\RecurrencePolicyReference;
use \TypedArray\TypedCollection;

final class RecurrencePolicyReferenceArray extends TypedCollection
{
    protected RecurrencePolicyReference $type;
}
