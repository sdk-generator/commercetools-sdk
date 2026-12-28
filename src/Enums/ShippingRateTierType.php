<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum ShippingRateTierType: string
{
    case CartClassification = 'CartClassification';
    case CartScore = 'CartScore';
    case CartValue = 'CartValue';
}
