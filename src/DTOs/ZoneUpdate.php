<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ZoneUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ZoneUpdate extends DTO
{
    #[Required]
    public ZoneUpdateActions $actions;

    #[Required]
    public int $version;
}
