<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductVariantAddedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public bool $staged;

    #[Required]
    public ProductVariant $variant;
}
