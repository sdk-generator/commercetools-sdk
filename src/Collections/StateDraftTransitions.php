<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\StateResourceIdentifier;
use \TypedArray\TypedCollection;

final class StateDraftTransitions extends TypedCollection
{
    protected StateResourceIdentifier $type;
}
