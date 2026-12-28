<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\MessagePayload;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Option343 extends DTO
{
    #[Required]
    public string $type;
}
