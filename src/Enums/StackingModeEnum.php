<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Describes how the Cart Discount interacts with other Discounts.
 *
 * Used by:
 * - CartDiscount.StackingMode
 * - CartDiscountDraft.StackingMode
 * - StackingMode
 */
enum StackingModeEnum: string
{
    case Stacking = 'Stacking';
    case StopAfterThisDiscount = 'StopAfterThisDiscount';
}
