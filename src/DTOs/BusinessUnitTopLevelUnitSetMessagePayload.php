<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BusinessUnitTopLevelUnitSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public BusinessUnitKeyReference $oldTopLevelUnit;

    #[Required]
    public BusinessUnitKeyReference $topLevelUnit;
}
