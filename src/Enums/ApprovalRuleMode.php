<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum ApprovalRuleMode: string
{
    case Explicit = 'Explicit';
    case ExplicitAndFromParent = 'ExplicitAndFromParent';
}
