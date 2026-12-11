<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * This mode determines how Discounts are distributed among items in a Cart.
 *
 * Used by:
 * - CartDiscountValueFixed.ApplicationMode
 * - CartDiscountValueFixedDraft.ApplicationMode
 * - CartDiscountValueRelative.ApplicationMode
 * - CartDiscountValueRelativeDraft.ApplicationMode
 * - DiscountApplicationMode
 */
enum ApplicationModeEnum: string
{
    case EvenDistribution = 'EvenDistribution';
    case IndividualApplication = 'IndividualApplication';
    case ProportionateDistribution = 'ProportionateDistribution';
}
