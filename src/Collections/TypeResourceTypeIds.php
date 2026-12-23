<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\Enums\ResourceTypeId;
use \TypedArray\TypedCollection;

final class TypeResourceTypeIds extends TypedCollection
{
    protected ResourceTypeId $type;
}
