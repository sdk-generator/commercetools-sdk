<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\BusinessUnitSetAssociatesActionAssociates;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class BusinessUnitSetAssociatesAction extends DTO
{
    #[Required]
    public string $action;

    #[Required, Items(max: 2000)]
    public BusinessUnitSetAssociatesActionAssociates $associates;
}
