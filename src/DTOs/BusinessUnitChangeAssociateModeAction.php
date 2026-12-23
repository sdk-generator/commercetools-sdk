<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\BusinessUnitAssociateMode;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BusinessUnitChangeAssociateModeAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public BusinessUnitAssociateMode $associateMode;

    #[Required]
    public bool $makeInheritedAssociatesExplicit;
}
