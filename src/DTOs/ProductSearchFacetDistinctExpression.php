<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductSearchFacetDistinctExpression extends DTO
{
    #[Required]
    public ProductSearchFacetDistinctValue $distinct;
}
