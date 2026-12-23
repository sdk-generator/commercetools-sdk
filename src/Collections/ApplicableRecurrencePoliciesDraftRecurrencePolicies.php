<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\RecurrencePolicyResourceIdentifier;
use \TypedArray\TypedCollection;

final class ApplicableRecurrencePoliciesDraftRecurrencePolicies extends TypedCollection
{
    protected RecurrencePolicyResourceIdentifier $type;
}
