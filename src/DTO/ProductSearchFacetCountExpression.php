<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductSearchFacetCountExpression extends DTO
{
    #[Required]
    public ProductSearchFacetCountValue $count;
}
