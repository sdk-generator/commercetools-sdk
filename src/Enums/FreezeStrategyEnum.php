<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Indicates how a [Cart](ctp:api:type:Cart) freeze behaves. For detailed behavior on each of these strategies, see [Freeze a Cart](/api/carts-orders-apis-overview#freeze-a-cart).
 *
 * Used by:
 * - Cart.FreezeStrategy
 * - CartFreezeCartAction.Strategy
 * - FreezeStrategy
 */
enum FreezeStrategyEnum: string
{
    case HardFreeze = 'HardFreeze';
    case SoftFreeze = 'SoftFreeze';
}
