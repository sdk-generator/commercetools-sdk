<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class ProductPriceKeySetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $key;

    #[Pattern('^[A-Za-z0-9_-]+$'), Length(min: 2, max: 256)]
    public string $oldKey;

    public string $priceId;

    #[Required]
    public bool $staged;

    #[Required]
    public int $variantId;
}
