<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\AttributeDefinition;
use \TypedArray\TypedCollection;

final class ProductTypeAttributes extends TypedCollection
{
    protected AttributeDefinition $type;
}
