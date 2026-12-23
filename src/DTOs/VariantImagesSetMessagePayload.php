<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{VariantImagesSetMessagePayloadImages, VariantImagesSetMessagePayloadOldImages};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VariantImagesSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public VariantImagesSetMessagePayloadImages $images;

    #[Required]
    public VariantImagesSetMessagePayloadOldImages $oldImages;

    #[Required]
    public ProductReference $product;

    #[Required]
    public bool $staged;
}
