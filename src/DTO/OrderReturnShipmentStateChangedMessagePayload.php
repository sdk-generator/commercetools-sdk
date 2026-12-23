<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Enums\ReturnShipmentState;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderReturnShipmentStateChangedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public string $returnItemId;

    #[Required]
    public ReturnShipmentState $returnShipmentState;
}
