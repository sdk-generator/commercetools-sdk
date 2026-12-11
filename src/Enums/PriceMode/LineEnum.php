<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\PriceMode;

/**
 * This mode indicates how the price is set for the Line Item.
 *
 * Used by:
 * - LineItemPriceMode
 */
enum LineEnum: string
{
    case ExternalPrice = 'ExternalPrice';
    case ExternalTotal = 'ExternalTotal';
    case Platform = 'Platform';
}
