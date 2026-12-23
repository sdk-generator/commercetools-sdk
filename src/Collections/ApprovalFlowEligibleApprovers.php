<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\RuleApprover;
use \TypedArray\TypedCollection;

final class ApprovalFlowEligibleApprovers extends TypedCollection
{
    protected RuleApprover $type;
}
