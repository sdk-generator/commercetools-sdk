<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\Hit;
use \TypedArray\TypedCollection;

final class HitArray extends TypedCollection
{
    protected Hit $type;
}
