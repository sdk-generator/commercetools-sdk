<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\ShipmentState;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StagedOrderChangeShipmentStateAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public ShipmentState $shipmentState;
}
