<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum CartTaxCalculationMode: string
{
    case LineItemLevel = 'LineItemLevel';
    case UnitPriceLevel = 'UnitPriceLevel';
}
