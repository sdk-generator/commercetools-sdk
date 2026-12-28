<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\State;
use \TypedArray\TypedCollection;

final class StateArray extends TypedCollection
{
    protected State $type;
}
