<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VariantSkuSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public string $oldSku;

    #[Required]
    public ProductReference $product;

    public string $sku;

    #[Required]
    public bool $staged;
}
