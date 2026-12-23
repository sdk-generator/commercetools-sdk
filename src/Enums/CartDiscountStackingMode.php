<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum CartDiscountStackingMode: string
{
    case Stacking = 'Stacking';
    case StopAfterThisDiscount = 'StopAfterThisDiscount';
}
