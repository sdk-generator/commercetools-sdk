<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\FieldContainer;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StagedOrderSetItemShippingAddressCustomTypeAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public string $addressKey;

    public FieldContainer $fields;

    public TypeResourceIdentifier $type;
}
