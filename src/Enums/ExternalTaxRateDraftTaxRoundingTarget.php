<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum ExternalTaxRateDraftTaxRoundingTarget: string
{
    case Net = 'Net';
    case Tax = 'Tax';
}
