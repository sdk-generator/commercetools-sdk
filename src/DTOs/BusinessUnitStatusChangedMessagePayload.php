<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\BusinessUnitStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BusinessUnitStatusChangedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public BusinessUnitStatus $active;
}
