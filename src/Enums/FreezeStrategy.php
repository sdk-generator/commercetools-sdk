<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum FreezeStrategy: string
{
    case HardFreeze = 'HardFreeze';
    case SoftFreeze = 'SoftFreeze';
}
