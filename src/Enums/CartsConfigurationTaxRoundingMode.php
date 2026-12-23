<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum CartsConfigurationTaxRoundingMode: string
{
    case HalfDown = 'HalfDown';
    case HalfEven = 'HalfEven';
    case HalfUp = 'HalfUp';
}
