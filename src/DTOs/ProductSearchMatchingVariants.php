<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ProductSearchMatchingVariantEntryArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductSearchMatchingVariants extends DTO
{
    #[Required]
    public bool $allMatched;

    #[Required]
    public ProductSearchMatchingVariantEntryArray $matchedVariants;
}
