<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\Attribute;
use \TypedArray\TypedCollection;

final class VariantCreatedMessagePayloadAttributes extends TypedCollection
{
    protected Attribute $type;
}
