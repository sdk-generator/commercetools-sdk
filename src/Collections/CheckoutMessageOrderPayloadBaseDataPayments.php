<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\PaymentReference;
use \TypedArray\TypedCollection;

final class CheckoutMessageOrderPayloadBaseDataPayments extends TypedCollection
{
    protected PaymentReference $type;
}
