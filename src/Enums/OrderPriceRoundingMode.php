<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum OrderPriceRoundingMode: string
{
    case HalfDown = 'HalfDown';
    case HalfEven = 'HalfEven';
    case HalfUp = 'HalfUp';
}
