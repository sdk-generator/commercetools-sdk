<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Collections\TaxedItemPriceTaxPortions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TaxedItemPrice extends DTO
{
    #[Required]
    public TaxedItemPriceTaxPortions $taxPortions;

    #[Required]
    public CentPrecisionMoney $totalGross;

    #[Required]
    public CentPrecisionMoney $totalNet;

    public CentPrecisionMoney $totalTax;
}
