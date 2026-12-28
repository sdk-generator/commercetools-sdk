<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ReplicaCartDraft extends DTO
{
    public string $key;

    #[Required]
    public stdClass $reference;
}
