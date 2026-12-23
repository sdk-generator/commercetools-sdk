<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderSetReturnItemCustomFieldAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public string $name;

    public string $returnItemId;

    public string $returnItemKey;

    public mixed $value;
}
