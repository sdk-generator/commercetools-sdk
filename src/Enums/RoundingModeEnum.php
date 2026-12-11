<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Determines how monetary values are rounded.
 *
 * Used by:
 * - Cart.PriceRoundingMode
 * - Cart.TaxRoundingMode
 * - CartDraft.TaxRoundingMode
 * - CartsConfiguration.PriceRoundingMode
 * - CartsConfiguration.TaxRoundingMode
 * - Order.PriceRoundingMode
 * - Order.TaxRoundingMode
 * - OrderImportDraft.PriceRoundingMode
 * - OrderImportDraft.TaxRoundingMode
 * - RoundingMode
 */
enum RoundingModeEnum: string
{
    case HalfDown = 'HalfDown';
    case HalfEven = 'HalfEven';
    case HalfUp = 'HalfUp';
}
