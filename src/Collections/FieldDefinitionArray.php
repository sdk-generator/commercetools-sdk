<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\FieldDefinition;
use \TypedArray\TypedCollection;

final class FieldDefinitionArray extends TypedCollection
{
    protected FieldDefinition $type;
}
