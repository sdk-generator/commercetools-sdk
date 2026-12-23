<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\ProductTailoringAttribute;
use \TypedArray\TypedCollection;

final class ProductTailoringCreatedMessagePayloadAttributes extends TypedCollection
{
    protected ProductTailoringAttribute $type;
}
