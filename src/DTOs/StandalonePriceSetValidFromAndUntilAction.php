<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StandalonePriceSetValidFromAndUntilAction extends DTO
{
    #[Required]
    public string $action;

    public string $validFrom;

    public string $validUntil;
}
