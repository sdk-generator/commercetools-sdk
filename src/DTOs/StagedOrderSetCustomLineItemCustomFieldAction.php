<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StagedOrderSetCustomLineItemCustomFieldAction extends DTO
{
    #[Required]
    public string $action;

    public string $customLineItemId;

    public string $customLineItemKey;

    #[Required]
    public string $name;

    public mixed $value;
}
