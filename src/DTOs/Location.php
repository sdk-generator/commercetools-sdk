<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Location extends DTO
{
    #[Required, Pattern('^[A-Z]{2}$')]
    public string $country;

    public string $state;
}
