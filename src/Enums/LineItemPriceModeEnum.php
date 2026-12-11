<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Determines if Cart Discounts can be applied to a Custom Line Item in the Cart.
 *
 * Used by:
 * - CustomLineItemDraft.PriceMode
 * - CustomLineItemImportDraft.PriceMode
 * - CustomLineItemPriceMode
 */
enum LineItemPriceModeEnum: string
{
    case External = 'External';
    case Standard = 'Standard';
}
