<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{VariantAttributesAttributeMetadataArray, VariantAttributesVariantArray};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VariantAttributes extends DTO
{
    #[Required]
    public VariantAttributesAttributeMetadataArray $attributes;

    #[Required]
    public string $productId;

    public string $productKey;

    #[Required]
    public VariantAttributesVariantArray $variants;
}
