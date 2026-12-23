<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\RuleApprover;
use \TypedArray\TypedCollection;

final class ApprovalFlowCurrentTierPendingApprovers extends TypedCollection
{
    protected RuleApprover $type;
}
