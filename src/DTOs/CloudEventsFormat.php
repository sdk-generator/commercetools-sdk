<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class CloudEventsFormat extends DTO
{
    #[Required]
    public string $type;

    #[Wire('cloudEventsVersion')]
    public const string CLOUDEVENTSVERSION = '1.0';
}
