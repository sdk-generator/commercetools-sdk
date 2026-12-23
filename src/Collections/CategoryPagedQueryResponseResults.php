<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\Category;
use \TypedArray\TypedCollection;

final class CategoryPagedQueryResponseResults extends TypedCollection
{
    protected Category $type;
}
