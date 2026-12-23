<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \stdClass;
use \CommercetoolsSDK\Enums\{ProductSearchFacetCountLevelEnum, ProductSearchFacetScopeEnum};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductSearchFacetCountValue extends DTO
{
    public stdClass $filter;

    public ProductSearchFacetCountLevelEnum $level;

    #[Required]
    public string $name;

    public ProductSearchFacetScopeEnum $scope;
}
