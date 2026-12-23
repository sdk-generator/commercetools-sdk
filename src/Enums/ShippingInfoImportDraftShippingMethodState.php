<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum ShippingInfoImportDraftShippingMethodState: string
{
    case DoesNotMatchCart = 'DoesNotMatchCart';
    case MatchesCart = 'MatchesCart';
}
