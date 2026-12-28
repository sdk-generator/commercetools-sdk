<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\SubRateArray;
use \CommercetoolsSDK\Enums\TaxRoundingTarget;
use \SDKRuntime\Attributes\{Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class ExternalTaxRateDraft extends DTO
{
    #[Range(min: 0, max: 1)]
    public float $amount;

    #[Required, Pattern('^[A-Z]{2}$')]
    public string $country;

    public bool $includedInPrice;

    #[Required]
    public string $name;

    public string $state;

    public SubRateArray $subRates;

    public TaxRoundingTarget $taxRoundingTarget;
}
