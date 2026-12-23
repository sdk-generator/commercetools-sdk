<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \stdClass;
use \CommercetoolsSDK\Enums\{ProductSearchFacetCountValueLevel, ProductSearchFacetCountValueScope};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductSearchFacetCountValue extends DTO
{
    public stdClass $filter;

    public ProductSearchFacetCountValueLevel $level;

    #[Required]
    public string $name;

    public ProductSearchFacetCountValueScope $scope;
}
