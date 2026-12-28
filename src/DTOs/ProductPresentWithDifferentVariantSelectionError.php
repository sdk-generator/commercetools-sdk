<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class ProductPresentWithDifferentVariantSelectionError extends DTO
{
    #[Required]
    public string $code;

    #[Required]
    public string $message;

    #[Discriminator('type', ['exclusion' => ProductVariantSelectionExclusion::class, 'includeAllExcept' => ProductVariantSelectionIncludeAllExcept::class, 'includeOnly' => ProductVariantSelectionIncludeOnly::class, 'inclusion' => ProductVariantSelectionInclusion::class]), Required]
    public ProductVariantSelectionExclusion|ProductVariantSelectionIncludeAllExcept|ProductVariantSelectionIncludeOnly|ProductVariantSelectionInclusion $existingVariantSelection;

    #[Required]
    public ProductReference $product;
}
