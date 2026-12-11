<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Indicates the state of a Discount Code in a Cart.
 *
 * If an Order is created from a Cart with a state other than `MatchesCart` or `ApplicationStoppedByGroupBestDeal`, a [DiscountCodeNonApplicable](ctp:api:type:DiscountCodeNonApplicableError) error is returned.
 *
 * For Orders created from a Cart with a `ApplicationStoppedByGroupBestDeal` state, the discount code is not applied.
 *
 * Used by:
 * - DiscountCodeState
 */
enum CodeStateEnum: string
{
    case ApplicationStoppedByGroupBestDeal = 'ApplicationStoppedByGroupBestDeal';
    case ApplicationStoppedByPreviousDiscount = 'ApplicationStoppedByPreviousDiscount';
    case DoesNotMatchCart = 'DoesNotMatchCart';
    case MatchesCart = 'MatchesCart';
    case MaxApplicationReached = 'MaxApplicationReached';
    case NotActive = 'NotActive';
    case NotValid = 'NotValid';
}
