<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\RecurringOrderScopeDraft;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Option3 extends DTO
{
    #[Required]
    public string $type;
}
