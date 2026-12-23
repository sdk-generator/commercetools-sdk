<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class StagedOrderSetCountryAction extends DTO
{
    #[Required]
    public string $action;

    #[Pattern('^[A-Z]{2}$')]
    public string $country;
}
