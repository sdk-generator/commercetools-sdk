<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\BusinessUnitUpdateActions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BusinessUnitUpdate extends DTO
{
    #[Required]
    public BusinessUnitUpdateActions $actions;

    #[Required]
    public int $version;
}
