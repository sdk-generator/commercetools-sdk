<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\CustomerGroup;
use \TypedArray\TypedCollection;

final class CustomerGroupPagedQueryResponseResults extends TypedCollection
{
    protected CustomerGroup $type;
}
