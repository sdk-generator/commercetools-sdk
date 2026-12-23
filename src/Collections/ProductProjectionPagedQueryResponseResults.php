<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\ProductProjection;
use \TypedArray\TypedCollection;

final class ProductProjectionPagedQueryResponseResults extends TypedCollection
{
    protected ProductProjection $type;
}
