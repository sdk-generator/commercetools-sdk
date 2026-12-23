<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\ProductType;
use \TypedArray\TypedCollection;

final class ProductTypePagedQueryResponseResults extends TypedCollection
{
    protected ProductType $type;
}
