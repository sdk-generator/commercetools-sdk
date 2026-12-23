<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\RecurringPaymentAllocation;
use \TypedArray\TypedCollection;

final class RecurringPaymentConfigurationPaymentAllocations extends TypedCollection
{
    protected RecurringPaymentAllocation $type;
}
