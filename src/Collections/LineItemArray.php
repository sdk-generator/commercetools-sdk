<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\LineItem;
use \TypedArray\TypedCollection;

final class LineItemArray extends TypedCollection
{
    protected LineItem $type;
}
