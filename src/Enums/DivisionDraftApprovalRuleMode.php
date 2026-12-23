<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum DivisionDraftApprovalRuleMode: string
{
    case Explicit = 'Explicit';
    case ExplicitAndFromParent = 'ExplicitAndFromParent';
}
