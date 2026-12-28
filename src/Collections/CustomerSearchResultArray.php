<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\CustomerSearchResult;
use \TypedArray\TypedCollection;

final class CustomerSearchResultArray extends TypedCollection
{
    protected CustomerSearchResult $type;
}
