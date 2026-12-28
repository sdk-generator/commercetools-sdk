<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\ProductUpdateAction;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Option49 extends DTO
{
    #[Required]
    public string $action;
}
