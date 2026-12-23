<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \stdClass;
use \CommercetoolsSDK\Collections\Strings;
use \CommercetoolsSDK\Enums\{ProductSearchFacetCountLevelEnum, ProductSearchFacetScopeEnum, SearchFieldType};
use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class ProductSearchFacetDistinctValue extends DTO
{
    #[Required]
    public string $field;

    public SearchFieldType $fieldType;

    public stdClass $filter;

    public Strings $includes;

    public string $language;

    public ProductSearchFacetCountLevelEnum $level;

    #[Format('int32'), Range(max: 200)]
    public int $limit;

    public string $missing;

    #[Required]
    public string $name;

    public ProductSearchFacetScopeEnum $scope;

    public ProductSearchFacetDistinctBucketSortExpression $sort;
}
