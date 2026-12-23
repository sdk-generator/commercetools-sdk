<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum DivisionAssociateMode: string
{
    case Explicit = 'Explicit';
    case ExplicitAndFromParent = 'ExplicitAndFromParent';
}
