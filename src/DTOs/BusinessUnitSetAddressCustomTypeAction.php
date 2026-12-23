<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\FieldContainer;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BusinessUnitSetAddressCustomTypeAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public string $addressId;

    public FieldContainer $fields;

    public TypeResourceIdentifier $type;
}
