<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\ApprovalRule;
use \TypedArray\TypedCollection;

final class ApprovalFlowRules extends TypedCollection
{
    protected ApprovalRule $type;
}
