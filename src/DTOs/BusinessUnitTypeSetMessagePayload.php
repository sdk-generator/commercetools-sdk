<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\BusinessUnitType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BusinessUnitTypeSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public BusinessUnitKeyReference $oldParentUnit;

    #[Required]
    public BusinessUnitType $oldUnitType;

    public BusinessUnitKeyReference $parentUnit;

    #[Required]
    public BusinessUnitType $unitType;
}
