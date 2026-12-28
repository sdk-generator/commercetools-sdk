<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\TransactionDraft;
use \TypedArray\TypedCollection;

final class TransactionDraftArray extends TypedCollection
{
    protected TransactionDraft $type;
}
