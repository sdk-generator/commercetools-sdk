<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\StoreKeyReference;
use \TypedArray\TypedCollection;

final class StoreKeyReferenceArray extends TypedCollection
{
    protected StoreKeyReference $type;
}
