<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\MyQuoteRequestUpdateAction;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Option1 extends DTO
{
    #[Required]
    public string $action;
}
