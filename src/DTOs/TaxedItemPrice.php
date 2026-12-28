<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\TaxPortionArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TaxedItemPrice extends DTO
{
    #[Required]
    public TaxPortionArray $taxPortions;

    #[Required]
    public CentPrecisionMoney $totalGross;

    #[Required]
    public CentPrecisionMoney $totalNet;

    public CentPrecisionMoney $totalTax;
}
