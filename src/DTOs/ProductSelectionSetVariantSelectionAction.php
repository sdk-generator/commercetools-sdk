<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class ProductSelectionSetVariantSelectionAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public ProductResourceIdentifier $product;

    #[Discriminator('type', ['exclusion' => ProductVariantSelectionExclusion::class, 'includeAllExcept' => ProductVariantSelectionIncludeAllExcept::class, 'includeOnly' => ProductVariantSelectionIncludeOnly::class, 'inclusion' => ProductVariantSelectionInclusion::class])]
    public ProductVariantSelectionExclusion|ProductVariantSelectionIncludeAllExcept|ProductVariantSelectionIncludeOnly|ProductVariantSelectionInclusion $variantSelection;
}
