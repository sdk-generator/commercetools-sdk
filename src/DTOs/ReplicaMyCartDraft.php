<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ReplicaMyCartDraft extends DTO
{
    #[Required]
    public stdClass $reference;
}
