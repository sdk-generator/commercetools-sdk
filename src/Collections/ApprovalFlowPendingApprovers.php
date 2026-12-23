<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTOs\RuleApprover;
use \TypedArray\TypedCollection;

final class ApprovalFlowPendingApprovers extends TypedCollection
{
    protected RuleApprover $type;
}
