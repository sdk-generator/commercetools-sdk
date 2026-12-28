<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\Customer;
use \TypedArray\TypedCollection;

final class CustomerArray extends TypedCollection
{
    protected Customer $type;
}
