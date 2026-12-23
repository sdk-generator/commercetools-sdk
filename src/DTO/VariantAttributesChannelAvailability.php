<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \SDKRuntime\Models\DTO;

final class VariantAttributesChannelAvailability extends DTO
{
    public int $availableQuantity;

    public bool $isOnStock;

    public int $restockableInDays;
}
