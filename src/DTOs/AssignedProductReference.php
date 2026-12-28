<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class AssignedProductReference extends DTO
{
    #[Required]
    public ProductReference $product;

    public ProductVariantExclusion $variantExclusion;

    #[Discriminator('type', ['exclusion' => ProductVariantSelectionExclusion::class, 'includeAllExcept' => ProductVariantSelectionIncludeAllExcept::class, 'includeOnly' => ProductVariantSelectionIncludeOnly::class, 'inclusion' => ProductVariantSelectionInclusion::class])]
    public ProductVariantSelectionExclusion|ProductVariantSelectionIncludeAllExcept|ProductVariantSelectionIncludeOnly|ProductVariantSelectionInclusion $variantSelection;
}
