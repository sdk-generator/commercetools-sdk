<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\VariantAttributesChannelAvailabilityMap;
use \SDKRuntime\Models\DTO;

final class VariantAttributesAvailability extends DTO
{
    public int $availableQuantity;

    public VariantAttributesChannelAvailabilityMap $channels;

    public bool $isOnStock;

    public int $restockableInDays;
}
