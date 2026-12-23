<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\OrderState;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StagedOrderChangeOrderStateAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public OrderState $orderState;
}
