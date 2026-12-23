<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\MyPayment;
use \TypedArray\TypedCollection;

final class MyPaymentPagedQueryResponseResults extends TypedCollection
{
    protected MyPayment $type;
}
