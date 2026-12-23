<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\{PriceRoundingMode, TaxRoundingMode};
use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class CartsConfiguration extends DTO
{
    public bool $countryTaxRateFallbackEnabled;

    #[Required, Range(min: 1, max: 365250)]
    public int $deleteDaysAfterLastModification;

    public PriceRoundingMode $priceRoundingMode;

    public TaxRoundingMode $taxRoundingMode;
}
