<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\ProductTailoringUpdateAction;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Option29 extends DTO
{
    #[Required]
    public string $action;
}
