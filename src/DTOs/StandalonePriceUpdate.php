<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\StandalonePriceUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StandalonePriceUpdate extends DTO
{
    #[Required]
    public StandalonePriceUpdateActions $actions;

    #[Required]
    public int $version;
}
