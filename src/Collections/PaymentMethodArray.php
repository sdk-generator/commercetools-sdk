<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\PaymentMethod;
use \TypedArray\TypedCollection;

final class PaymentMethodArray extends TypedCollection
{
    protected PaymentMethod $type;
}
