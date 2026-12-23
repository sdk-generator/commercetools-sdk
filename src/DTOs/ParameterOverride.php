<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\NullableMixeds;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ParameterOverride extends DTO
{
    public NullableMixeds $allowedTypes;

    public mixed $const;

    public mixed $default;

    public string $description;

    #[Required]
    public string $name;
}
