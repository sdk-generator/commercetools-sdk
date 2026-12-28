<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\TaxPortionDraftArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StagedOrderSetOrderTotalTaxAction extends DTO
{
    #[Required]
    public string $action;

    public TaxPortionDraftArray $externalTaxPortions;

    #[Required]
    public Money $externalTotalGross;
}
