<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\StateReference;
use \TypedArray\TypedCollection;

final class StateTransitions extends TypedCollection
{
    protected StateReference $type;
}
