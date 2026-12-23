<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \stdClass;
use \CommercetoolsSDK\Enums\{ProductSearchFacetScopeEnum, SearchFieldType};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductSearchFacetStatsValue extends DTO
{
    #[Required]
    public string $field;

    public SearchFieldType $fieldType;

    public stdClass $filter;

    #[Required]
    public string $name;

    public ProductSearchFacetScopeEnum $scope;
}
