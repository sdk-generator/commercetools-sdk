<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\SelectionMode;

/**
 * Indicates how the price of a [Line Item](ctp:api:type:LineItem) or [Custom Line Item](ctp:api:type:CustomLineItem) is selected during Order creation.
 *
 * Used by:
 * - PriceSelectionMode
 */
enum PriceEnum: string
{
    case Dynamic = 'Dynamic';
    case Fixed = 'Fixed';
}
