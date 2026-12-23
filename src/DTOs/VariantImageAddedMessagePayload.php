<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VariantImageAddedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public Image $image;

    #[Required]
    public ProductReference $product;

    #[Required]
    public bool $staged;
}
