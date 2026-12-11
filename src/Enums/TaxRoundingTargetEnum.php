<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * For a [TaxRate](ctp:api:type:TaxRate) that is included in the price, this value determines which of the two derived amounts the [RoundingMode](ctp:api:type:RoundingMode) set by `taxRoundingMode` is applied to. The other amount is the exact difference from the gross price, so `totalNet` plus `totalTax` on [TaxedPrice](ctp:api:type:TaxedPrice) always equals `totalGross`.
 *
 * This field has no effect if `includedInPrice` is `false`. In that case, the net price is supplied exactly, so rounding the gross price and rounding the tax amount give the same result.
 *
 * For more information, see [Tax rounding target](/api/carts-orders-apis-overview#tax-rounding-target).
 *
 * Used by:
 * - ExternalTaxRateDraft.TaxRoundingTarget
 * - TaxRate.TaxRoundingTarget
 * - TaxRateDraft.TaxRoundingTarget
 * - TaxRoundingTarget
 */
enum TaxRoundingTargetEnum: string
{
    case Net = 'Net';
    case Tax = 'Tax';
}
