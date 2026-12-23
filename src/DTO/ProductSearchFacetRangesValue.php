<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \stdClass;
use \CommercetoolsSDK\Collections\ProductSearchFacetRangesValueRanges;
use \CommercetoolsSDK\Enums\{ProductSearchFacetCountLevelEnum, ProductSearchFacetScopeEnum, SearchFieldType};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductSearchFacetRangesValue extends DTO
{
    #[Required]
    public string $field;

    public SearchFieldType $fieldType;

    public stdClass $filter;

    public string $language;

    public ProductSearchFacetCountLevelEnum $level;

    #[Required]
    public string $name;

    #[Required]
    public ProductSearchFacetRangesValueRanges $ranges;

    public ProductSearchFacetScopeEnum $scope;
}
