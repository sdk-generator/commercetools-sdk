<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\ApproverDisjunction;
use \TypedArray\TypedCollection;

final class ApproverConjunctionAnd extends TypedCollection
{
    protected ApproverDisjunction $type;
}
