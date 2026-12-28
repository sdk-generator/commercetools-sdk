<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\FieldContainer;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StagedOrderSetCustomLineItemCustomTypeAction extends DTO
{
    #[Required]
    public string $action;

    public string $customLineItemId;

    public string $customLineItemKey;

    public FieldContainer $fields;

    public TypeResourceIdentifier $type;
}
