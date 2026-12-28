<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CustomerCustomTypeSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public CustomFields $customFields;

    public string $previousTypeId;
}
