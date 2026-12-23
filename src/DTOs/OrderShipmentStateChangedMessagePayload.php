<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\ShipmentState;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class OrderShipmentStateChangedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public ShipmentState $oldShipmentState;

    #[Required]
    public ShipmentState $shipmentState;
}
