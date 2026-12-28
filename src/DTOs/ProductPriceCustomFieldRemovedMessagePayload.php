<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductPriceCustomFieldRemovedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public string $name;

    #[Required]
    public string $priceId;

    #[Required]
    public bool $staged;

    #[Required]
    public int $variantId;
}
