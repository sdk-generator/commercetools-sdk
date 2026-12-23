<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \stdClass;
use \CommercetoolsSDK\Collections\Strings;
use \CommercetoolsSDK\Enums\{Level2, Scope, SearchFieldType};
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

    public Level2 $level;

    #[Format('int32'), Range(max: 200)]
    public int $limit;

    public string $missing;

    #[Required]
    public string $name;

    public Scope $scope;

    public ProductSearchFacetDistinctBucketSortExpression $sort;
}
