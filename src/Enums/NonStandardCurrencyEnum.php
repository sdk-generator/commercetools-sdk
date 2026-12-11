<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Currencies whose fraction digits are not compliant with [ISO 4217](https://en.wikipedia.org/wiki/ISO_4217).
 *
 * These currencies are treated separately (from their ISO equivalents); for example, a Product Discount for `HUF0` will not apply to a `HUF` price.
 *
 * Used by:
 * - NonStandardCurrency
 */
enum NonStandardCurrencyEnum: string
{
    case CZK0 = 'CZK0';
    case HUF0 = 'HUF0';
    case ILS0 = 'ILS0';
    case KZT0 = 'KZT0';
    case TRY0 = 'TRY0';
    case TWD0 = 'TWD0';
}
