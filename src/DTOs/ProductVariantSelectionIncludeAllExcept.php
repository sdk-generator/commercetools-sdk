<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\Strings;
use \CommercetoolsSDK\Enums\ProductVariantSelectionTypeEnum;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductVariantSelectionIncludeAllExcept extends DTO
{
    #[Required]
    public ProductVariantSelectionTypeEnum $type;

    #[Required]
    public Strings $skus;
}
