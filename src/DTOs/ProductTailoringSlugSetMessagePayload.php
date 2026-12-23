<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\LocalizedString;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductTailoringSlugSetMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public LocalizedString $oldSlug;

    #[Required]
    public ProductReference $product;

    public string $productKey;

    public LocalizedString $slug;

    #[Required]
    public StoreKeyReference $store;
}
