<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\PriceMode;

/**
 * This mode determines the type of Prices used for [price selection](/api/pricing-and-discounts-overview#price-selection) by Line Items and Products.
 * For more information about the difference between the Prices, see [Pricing](/api/pricing-and-discounts-overview).
 *
 * In Projects with the [ProductCatalogModel](ctp:api:type:ProductCatalogModel) `Classic`, you can configure the price mode.
 * In Projects with the `Modular` catalog model, the price mode is always `Standalone` and cannot be configured.
 *
 * Used by:
 * - Product.PriceMode
 * - ProductDraft.PriceMode
 * - ProductPriceModeEnum
 * - ProductSetPriceModeAction.PriceMode
 */
enum ProductEnum: string
{
    case Embedded = 'Embedded';
    case Standalone = 'Standalone';
}
