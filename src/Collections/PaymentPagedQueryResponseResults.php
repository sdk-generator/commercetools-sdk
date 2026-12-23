<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\Payment;
use \TypedArray\TypedCollection;

final class PaymentPagedQueryResponseResults extends TypedCollection
{
    protected Payment $type;
}
