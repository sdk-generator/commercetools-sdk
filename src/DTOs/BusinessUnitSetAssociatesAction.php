<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\AssociateDraftArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class BusinessUnitSetAssociatesAction extends DTO
{
    #[Required]
    public string $action;

    #[Required, Length(max: 2000)]
    public AssociateDraftArray $associates;
}
