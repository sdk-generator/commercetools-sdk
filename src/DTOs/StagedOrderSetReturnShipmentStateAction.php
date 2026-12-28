<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\ReturnShipmentState;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class StagedOrderSetReturnShipmentStateAction extends DTO
{
    #[Required]
    public string $action;

    public string $returnItemId;

    public string $returnItemKey;

    #[Required]
    public ReturnShipmentState $shipmentState;
}
