<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\State;

/**
 * Determines whether the selected [ShippingMethod](ctp:api:type:ShippingMethod) is allowed for the Cart. For more information, see [Predicates](/shipping-delivery-apis-overview#predicates).
 *
 * Used by:
 * - ShippingInfoImportDraft.ShippingMethodState
 * - ShippingMethodState
 */
enum ShippingMethodEnum: string
{
    case DoesNotMatchCart = 'DoesNotMatchCart';
    case MatchesCart = 'MatchesCart';
}
