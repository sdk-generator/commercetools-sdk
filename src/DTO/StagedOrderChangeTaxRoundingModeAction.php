<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Enums\RoundingMode;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StagedOrderChangeTaxRoundingModeAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public RoundingMode $taxRoundingMode;
}
