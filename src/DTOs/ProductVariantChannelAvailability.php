<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductVariantChannelAvailability extends DTO
{
    public int $availableQuantity;

    #[Required]
    public string $id;

    public bool $isOnStock;

    public int $restockableInDays;

    #[Required]
    public int $version;
}
