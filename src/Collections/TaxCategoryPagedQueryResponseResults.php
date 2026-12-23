<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\TaxCategory;
use \TypedArray\TypedCollection;

final class TaxCategoryPagedQueryResponseResults extends TypedCollection
{
    protected TaxCategory $type;
}
