<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\Transaction;
use \TypedArray\TypedCollection;

final class PaymentTransactions extends TypedCollection
{
    protected Transaction $type;
}
