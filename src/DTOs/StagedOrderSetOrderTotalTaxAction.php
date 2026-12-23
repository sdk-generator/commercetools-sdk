<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\StagedOrderSetOrderTotalTaxActionExternalTaxPortions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StagedOrderSetOrderTotalTaxAction extends DTO
{
    #[Required]
    public string $action;

    public StagedOrderSetOrderTotalTaxActionExternalTaxPortions $externalTaxPortions;

    #[Required]
    public Money $externalTotalGross;
}
