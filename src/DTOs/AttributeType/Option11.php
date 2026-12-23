<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\AttributeType;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Option11 extends DTO
{
    #[Required]
    public string $name;
}
