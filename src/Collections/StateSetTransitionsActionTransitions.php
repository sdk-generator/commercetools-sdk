<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\StateResourceIdentifier;
use \TypedArray\TypedCollection;

final class StateSetTransitionsActionTransitions extends TypedCollection
{
    protected StateResourceIdentifier $type;
}
