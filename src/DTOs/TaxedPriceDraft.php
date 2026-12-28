<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\TaxPortionDraftArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TaxedPriceDraft extends DTO
{
    #[Required]
    public TaxPortionDraftArray $taxPortions;

    #[Required]
    public Money $totalGross;

    #[Required]
    public Money $totalNet;

    public TypedMoneyDraft $totalTax;
}
