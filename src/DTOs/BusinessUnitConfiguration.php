<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\MyBusinessUnitStatusOnCreation;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BusinessUnitConfiguration extends DTO
{
    public AssociateRoleKeyReference $myBusinessUnitAssociateRoleOnCreation;

    #[Required]
    public MyBusinessUnitStatusOnCreation $myBusinessUnitStatusOnCreation;
}
