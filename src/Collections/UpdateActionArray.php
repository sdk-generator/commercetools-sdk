<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\UpdateAction;
use \TypedArray\TypedCollection;

final class UpdateActionArray extends TypedCollection
{
    protected UpdateAction $type;
}
