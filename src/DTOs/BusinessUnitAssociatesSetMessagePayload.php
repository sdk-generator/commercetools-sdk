<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\BusinessUnitAssociatesSetMessagePayloadAssociates;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BusinessUnitAssociatesSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public BusinessUnitAssociatesSetMessagePayloadAssociates $associates;
}
