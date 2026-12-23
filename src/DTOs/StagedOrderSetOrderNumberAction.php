<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StagedOrderSetOrderNumberAction extends DTO
{
    #[Required]
    public string $action;

    public string $orderNumber;
}
