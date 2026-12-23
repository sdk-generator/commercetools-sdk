<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\Numbers;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class GeoJsonPoint extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public Numbers $coordinates;
}
