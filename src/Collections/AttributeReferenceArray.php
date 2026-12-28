<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\AttributeReference;
use \TypedArray\TypedCollection;

final class AttributeReferenceArray extends TypedCollection
{
    protected AttributeReference $type;
}
