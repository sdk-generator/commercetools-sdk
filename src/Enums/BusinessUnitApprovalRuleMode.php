<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum BusinessUnitApprovalRuleMode: string
{
    case Explicit = 'Explicit';
    case ExplicitAndFromParent = 'ExplicitAndFromParent';
}
