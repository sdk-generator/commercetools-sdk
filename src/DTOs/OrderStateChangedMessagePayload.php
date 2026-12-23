<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\OrderState;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderStateChangedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public OrderState $oldOrderState;

    #[Required]
    public OrderState $orderState;
}
