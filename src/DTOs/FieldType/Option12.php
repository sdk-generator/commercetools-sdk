<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\FieldType;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Option12 extends DTO
{
    #[Required]
    public string $name;
}
