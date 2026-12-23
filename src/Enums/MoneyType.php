<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum MoneyType: string
{
    case CentPrecision = 'centPrecision';
    case HighPrecision = 'highPrecision';
}
