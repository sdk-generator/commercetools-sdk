<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\CustomObject;
use \TypedArray\TypedCollection;

final class CustomObjectArray extends TypedCollection
{
    protected CustomObject $type;
}
