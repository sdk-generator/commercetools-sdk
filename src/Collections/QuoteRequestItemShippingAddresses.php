<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\Address;
use \TypedArray\TypedCollection;

final class QuoteRequestItemShippingAddresses extends TypedCollection
{
    protected Address $type;
}
