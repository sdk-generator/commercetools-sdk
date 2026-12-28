<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ExternalTaxAmountDraft extends DTO
{
    #[Required]
    public ExternalTaxRateDraft $taxRate;

    #[Required]
    public Money $totalGross;
}
