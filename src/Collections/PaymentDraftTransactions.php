<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\TransactionDraft;
use \TypedArray\TypedCollection;

final class PaymentDraftTransactions extends TypedCollection
{
    protected TransactionDraft $type;
}
