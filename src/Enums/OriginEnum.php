<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Indicates who created the Cart.
 *
 * Used by:
 * - Cart.Origin
 * - CartDraft.Origin
 * - CartOrigin
 * - Order.Origin
 * - OrderImportDraft.Origin
 */
enum OriginEnum: string
{
    case Customer = 'Customer';
    case Merchant = 'Merchant';
    case Quote = 'Quote';
    case RecurringOrder = 'RecurringOrder';
}
