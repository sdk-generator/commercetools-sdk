<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\BusinessUnitConfigurationMyBusinessUnitStatusOnCreation;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BusinessUnitConfiguration extends DTO
{
    public AssociateRoleKeyReference $myBusinessUnitAssociateRoleOnCreation;

    #[Required]
    public BusinessUnitConfigurationMyBusinessUnitStatusOnCreation $myBusinessUnitStatusOnCreation;
}
