<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Indicates how taxes are set on the Cart.
 *
 * Used by:
 * - Cart.TaxMode
 * - CartDraft.TaxMode
 * - MyCartDraft.TaxMode
 * - Order.TaxMode
 * - TaxMode
 */
enum TaxModeEnum: string
{
    case Disabled = 'Disabled';
    case External = 'External';
    case ExternalAmount = 'ExternalAmount';
    case Platform = 'Platform';
}
