<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AttributePlainEnumValue extends DTO
{
    #[Required]
    public string $key;

    #[Required]
    public string $label;
}
