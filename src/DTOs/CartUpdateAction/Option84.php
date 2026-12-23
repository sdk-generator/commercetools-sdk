<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\CartUpdateAction;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Option84 extends DTO
{
    #[Required]
    public string $action;
}
