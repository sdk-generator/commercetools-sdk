<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\BusinessUnitSearchResult;
use \TypedArray\TypedCollection;

final class BusinessUnitSearchResultArray extends TypedCollection
{
    protected BusinessUnitSearchResult $type;
}
