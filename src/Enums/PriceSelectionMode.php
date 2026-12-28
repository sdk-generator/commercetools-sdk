<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum PriceSelectionMode: string
{
    case Dynamic = 'Dynamic';
    case Fixed = 'Fixed';
}
