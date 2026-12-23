<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\ApprovalFlowUpdateAction;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Option4 extends DTO
{
    #[Required]
    public string $action;
}
