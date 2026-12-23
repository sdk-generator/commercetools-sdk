<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductPriceChangedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public Price $newPrice;

    #[Required]
    public Price $oldPrice;

    public Price $oldStagedPrice;

    #[Required]
    public bool $staged;

    #[Required]
    public int $variantId;
}
