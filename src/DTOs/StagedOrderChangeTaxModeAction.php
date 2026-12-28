<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\TaxMode;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StagedOrderChangeTaxModeAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public TaxMode $taxMode;
}
