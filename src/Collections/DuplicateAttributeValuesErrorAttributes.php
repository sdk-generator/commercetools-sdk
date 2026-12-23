<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\Attribute;
use \TypedArray\TypedCollection;

final class DuplicateAttributeValuesErrorAttributes extends TypedCollection
{
    protected Attribute $type;
}
