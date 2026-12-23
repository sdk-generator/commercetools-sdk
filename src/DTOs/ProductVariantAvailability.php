<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ProductVariantChannelAvailabilityMap;
use \SDKRuntime\Models\DTO;

final class ProductVariantAvailability extends DTO
{
    public int $availableQuantity;

    public ProductVariantChannelAvailabilityMap $channels;

    public string $id;

    public bool $isOnStock;

    public int $restockableInDays;

    public int $version;
}
