<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum PriceRoundingMode: string
{
    case HalfDown = 'HalfDown';
    case HalfEven = 'HalfEven';
    case HalfUp = 'HalfUp';
}
