<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Determines in which [Tax calculation mode](/carts-orders-apis-overview#tax-calculation-mode) taxed prices are calculated.
 *
 * Used by:
 * - Cart.TaxCalculationMode
 * - CartDraft.TaxCalculationMode
 * - Order.TaxCalculationMode
 * - OrderImportDraft.TaxCalculationMode
 * - TaxCalculationMode
 */
enum TaxCalculationModeEnum: string
{
    case LineItemLevel = 'LineItemLevel';
    case UnitPriceLevel = 'UnitPriceLevel';
}
