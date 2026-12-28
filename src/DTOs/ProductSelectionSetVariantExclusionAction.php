<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductSelectionSetVariantExclusionAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public ProductResourceIdentifier $product;

    public ProductVariantExclusion $variantExclusion;
}
