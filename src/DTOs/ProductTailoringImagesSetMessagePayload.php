<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ImageArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductTailoringImagesSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public ImageArray $images;

    public ImageArray $oldImages;

    #[Required]
    public ProductReference $product;

    public string $productKey;

    #[Required]
    public StoreKeyReference $store;

    #[Required]
    public int $variantId;
}
