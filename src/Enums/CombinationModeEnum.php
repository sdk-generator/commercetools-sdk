<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Defines how Product Discounts and Cart Discounts are combined for Line Items in every Cart of the Project.
 *
 * Used by:
 * - DiscountCombinationMode
 */
enum CombinationModeEnum: string
{
    case BestDeal = 'BestDeal';
    case Stacking = 'Stacking';
}
