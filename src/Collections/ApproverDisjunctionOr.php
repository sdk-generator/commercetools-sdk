<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\RuleApprover;
use \TypedArray\TypedCollection;

final class ApproverDisjunctionOr extends TypedCollection
{
    protected RuleApprover $type;
}
