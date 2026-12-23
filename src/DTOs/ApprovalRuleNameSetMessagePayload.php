<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApprovalRuleNameSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public string $name;

    #[Required]
    public string $oldName;
}
