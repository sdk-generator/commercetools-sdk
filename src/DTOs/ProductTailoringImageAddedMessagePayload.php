<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductTailoringImageAddedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public Image $image;

    #[Required]
    public ProductReference $product;

    public string $productKey;

    #[Required]
    public StoreKeyReference $store;

    #[Required]
    public int $variantId;
}
