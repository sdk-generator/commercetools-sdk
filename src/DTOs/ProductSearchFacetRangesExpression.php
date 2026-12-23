<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductSearchFacetRangesExpression extends DTO
{
    #[Required]
    public ProductSearchFacetRangesValue $ranges;
}
