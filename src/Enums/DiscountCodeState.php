<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum DiscountCodeState: string
{
    case ApplicationStoppedByGroupBestDeal = 'ApplicationStoppedByGroupBestDeal';
    case ApplicationStoppedByPreviousDiscount = 'ApplicationStoppedByPreviousDiscount';
    case DoesNotMatchCart = 'DoesNotMatchCart';
    case MatchesCart = 'MatchesCart';
    case MaxApplicationReached = 'MaxApplicationReached';
    case NotActive = 'NotActive';
    case NotValid = 'NotValid';
}
