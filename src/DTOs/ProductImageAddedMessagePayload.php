<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductImageAddedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    #[Required]
    public Image $image;

    #[Required]
    public bool $staged;

    #[Required]
    public int $variantId;
}
