<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class ProductSelectionAssignment extends DTO
{
    #[Required]
    public ProductReference $product;

    #[Required]
    public ProductSelectionReference $productSelection;

    public ProductVariantExclusion $variantExclusion;

    #[Discriminator('type', ['exclusion' => ProductVariantSelectionExclusion::class, 'includeAllExcept' => ProductVariantSelectionIncludeAllExcept::class, 'includeOnly' => ProductVariantSelectionIncludeOnly::class, 'inclusion' => ProductVariantSelectionInclusion::class])]
    public ProductVariantSelectionExclusion|ProductVariantSelectionIncludeAllExcept|ProductVariantSelectionIncludeOnly|ProductVariantSelectionInclusion $variantSelection;
}
