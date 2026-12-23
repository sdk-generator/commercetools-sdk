<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class ProductPriceCustomFieldChangedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public string $name;

    #[Required]
    public string $priceId;

    #[Required]
    public bool $staged;

    #[Required, NullableField]
    public mixed $value;

    #[Required]
    public int $variantId;
}
