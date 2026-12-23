<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Enums\TaxCalculationMode;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StagedOrderChangeTaxCalculationModeAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public TaxCalculationMode $taxCalculationMode;
}
