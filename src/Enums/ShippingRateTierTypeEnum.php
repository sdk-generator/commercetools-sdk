<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Used by:
 * - ShippingRateTierType
 */
enum ShippingRateTierTypeEnum: string
{
    case CartClassification = 'CartClassification';
    case CartScore = 'CartScore';
    case CartValue = 'CartValue';
}
