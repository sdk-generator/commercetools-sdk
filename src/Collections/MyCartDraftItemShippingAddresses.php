<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\BaseAddress;
use \TypedArray\TypedCollection;

final class MyCartDraftItemShippingAddresses extends TypedCollection
{
    protected BaseAddress $type;
}
