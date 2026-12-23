<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\PaymentAllocationDraft;
use \TypedArray\TypedCollection;

final class RecurringPaymentConfigurationDraftPaymentAllocations extends TypedCollection
{
    protected PaymentAllocationDraft $type;
}
