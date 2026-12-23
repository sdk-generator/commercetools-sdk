<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\BusinessUnitType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BusinessUnitSetUnitTypeAction extends DTO
{
    #[Required]
    public string $action;

    public BusinessUnitResourceIdentifier $parentUnit;

    #[Required]
    public BusinessUnitType $unitType;
}
