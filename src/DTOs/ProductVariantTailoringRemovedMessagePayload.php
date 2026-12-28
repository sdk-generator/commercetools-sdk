<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductVariantTailoringRemovedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public ProductReference $product;

    public string $productKey;

    #[Required]
    public StoreKeyReference $store;

    #[Required]
    public ProductVariantTailoring $variant;

    #[Required]
    public int $variantId;
}
