<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum TaxRateDraftTaxRoundingTarget: string
{
    case Net = 'Net';
    case Tax = 'Tax';
}
