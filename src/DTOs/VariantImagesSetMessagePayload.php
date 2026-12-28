<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ImageArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VariantImagesSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public ImageArray $images;

    #[Required]
    public ImageArray $oldImages;

    #[Required]
    public ProductReference $product;

    #[Required]
    public bool $staged;
}
