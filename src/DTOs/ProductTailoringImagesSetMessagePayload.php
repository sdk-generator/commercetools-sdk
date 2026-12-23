<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    ProductTailoringImagesSetMessagePayloadImages, ProductTailoringImagesSetMessagePayloadOldImages
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductTailoringImagesSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public ProductTailoringImagesSetMessagePayloadImages $images;

    public ProductTailoringImagesSetMessagePayloadOldImages $oldImages;

    #[Required]
    public ProductReference $product;

    public string $productKey;

    #[Required]
    public StoreKeyReference $store;

    #[Required]
    public int $variantId;
}
