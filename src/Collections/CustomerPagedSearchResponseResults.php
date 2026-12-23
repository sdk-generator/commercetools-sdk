<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\CustomerSearchResult;
use \TypedArray\TypedCollection;

final class CustomerPagedSearchResponseResults extends TypedCollection
{
    protected CustomerSearchResult $type;
}
