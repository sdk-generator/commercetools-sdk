<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum TaxCalculationMode: string
{
    case LineItemLevel = 'LineItemLevel';
    case UnitPriceLevel = 'UnitPriceLevel';
}
