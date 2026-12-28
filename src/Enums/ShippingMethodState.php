<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum ShippingMethodState: string
{
    case DoesNotMatchCart = 'DoesNotMatchCart';
    case MatchesCart = 'MatchesCart';
}
