<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\AttributeGroup;
use \TypedArray\TypedCollection;

final class AttributeGroupArray extends TypedCollection
{
    protected AttributeGroup $type;
}
