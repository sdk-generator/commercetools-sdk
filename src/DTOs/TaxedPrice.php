<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\TaxedPriceTaxPortions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TaxedPrice extends DTO
{
    #[Required]
    public TaxedPriceTaxPortions $taxPortions;

    #[Required]
    public CentPrecisionMoney $totalGross;

    #[Required]
    public CentPrecisionMoney $totalNet;

    public CentPrecisionMoney $totalTax;
}
