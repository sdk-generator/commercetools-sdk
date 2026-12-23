<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\VariantUpdateAction;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Option21 extends DTO
{
    #[Required]
    public string $action;
}
