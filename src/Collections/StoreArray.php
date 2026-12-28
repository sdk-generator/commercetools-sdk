<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\Store;
use \TypedArray\TypedCollection;

final class StoreArray extends TypedCollection
{
    protected Store $type;
}
