<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Enums\RoundingMode;
use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class CartsConfiguration extends DTO
{
    public bool $countryTaxRateFallbackEnabled;

    #[Required, Range(min: 1, max: 365250)]
    public int $deleteDaysAfterLastModification;

    public RoundingMode $priceRoundingMode;

    public RoundingMode $taxRoundingMode;
}
