<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\Customer;
use \TypedArray\TypedCollection;

final class CustomerPagedQueryResponseResults extends TypedCollection
{
    protected Customer $type;
}
