<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\RoundingMode;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProjectChangePriceRoundingModeAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public RoundingMode $priceRoundingMode;
}
