<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\TaxRateDraftSubRates;
use \CommercetoolsSDK\Enums\TaxRateDraftTaxRoundingTarget;
use \SDKRuntime\Attributes\{Length, Pattern, Range, Required};
use \SDKRuntime\Models\DTO;

final class TaxRateDraft extends DTO
{
    #[Range(min: 0, max: 1)]
    public float $amount;

    #[Required, Pattern('^[A-Z]{2}$')]
    public string $country;

    #[Required]
    public bool $includedInPrice;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    #[Required]
    public string $name;

    public string $state;

    public TaxRateDraftSubRates $subRates;

    public TaxRateDraftTaxRoundingTarget $taxRoundingTarget;
}
