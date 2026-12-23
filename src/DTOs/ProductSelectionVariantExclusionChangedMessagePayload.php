<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductSelectionVariantExclusionChangedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public ProductVariantExclusion $newVariantExclusion;

    public ProductVariantExclusion $oldVariantExclusion;

    #[Required]
    public ProductReference $product;
}
