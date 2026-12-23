<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum CartDiscountDraftStackingMode: string
{
    case Stacking = 'Stacking';
    case StopAfterThisDiscount = 'StopAfterThisDiscount';
}
