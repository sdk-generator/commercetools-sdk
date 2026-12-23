<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\PaymentMethod;
use \TypedArray\TypedCollection;

final class PaymentMethodPagedQueryResponseResults extends TypedCollection
{
    protected PaymentMethod $type;
}
