<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum DivisionDraftStoreMode: string
{
    case Explicit = 'Explicit';
    case FromParent = 'FromParent';
}
