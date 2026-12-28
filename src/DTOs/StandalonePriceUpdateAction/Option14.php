<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StandalonePriceUpdateAction;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Option14 extends DTO
{
    #[Required]
    public string $action;
}
