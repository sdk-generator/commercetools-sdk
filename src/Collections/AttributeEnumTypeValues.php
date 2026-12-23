<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\AttributePlainEnumValue;
use \TypedArray\TypedCollection;

final class AttributeEnumTypeValues extends TypedCollection
{
    protected AttributePlainEnumValue $type;
}
