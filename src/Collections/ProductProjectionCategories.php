<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\CategoryReference;
use \TypedArray\TypedCollection;

final class ProductProjectionCategories extends TypedCollection
{
    protected CategoryReference $type;
}
