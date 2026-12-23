<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum CompanyApprovalRuleMode: string
{
    case Explicit = 'Explicit';
    case ExplicitAndFromParent = 'ExplicitAndFromParent';
}
