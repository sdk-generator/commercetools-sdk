<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum CartFreezeStrategy: string
{
    case HardFreeze = 'HardFreeze';
    case SoftFreeze = 'SoftFreeze';
}
