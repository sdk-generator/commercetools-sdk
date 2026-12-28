<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum CartPriceRoundingMode: string
{
    case HalfDown = 'HalfDown';
    case HalfEven = 'HalfEven';
    case HalfUp = 'HalfUp';
}
