<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\TaxRateSubRates;
use \CommercetoolsSDK\Enums\TaxRateTaxRoundingTarget;
use \SDKRuntime\Attributes\{Length, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class TaxRate extends DTO
{
    #[Required, Range(min: 0, max: 1)]
    public float $amount;

    #[Required, Pattern('^[A-Z]{2}$')]
    public string $country;

    public string $id;

    #[Required]
    public bool $includedInPrice;

    #[Pattern('^[a-zA-Z0-9_-]'), Length(min: 2, max: 256)]
    public string $key;

    #[Required]
    public string $name;

    public string $state;

    public TaxRateSubRates $subRates;

    public TaxRateTaxRoundingTarget $taxRoundingTarget;
}
