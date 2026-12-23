<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum TypedMoneyDraftType: string
{
    case CentPrecision = 'centPrecision';
    case HighPrecision = 'highPrecision';
}
