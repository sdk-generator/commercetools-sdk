<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum DivisionDraftAssociateMode: string
{
    case Explicit = 'Explicit';
    case ExplicitAndFromParent = 'ExplicitAndFromParent';
}
