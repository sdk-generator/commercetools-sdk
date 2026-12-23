<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum AssociateMode: string
{
    case Explicit = 'Explicit';
    case ExplicitAndFromParent = 'ExplicitAndFromParent';
}
