<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RecurringOrderCustomTypeSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public CustomFields $customFields;

    public string $previousTypeId;
}
