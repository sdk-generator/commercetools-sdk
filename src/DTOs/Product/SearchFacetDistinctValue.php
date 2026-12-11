<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class SearchFacetDistinctValue extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'field',
        'name',
    ];

    protected const array VALIDATION = [
        'limit' => [
            'maximum' => 200,
            'format' => 'int32',
        ],
    ];

    /**
     * The [searchable Product field](/api/projects/product-search#searchable-product-fields) to facet on.
     */
    public string $field;
    public \CommercetoolsSDK\Enums\FieldTypeEnum $fieldType;
    public \stdClass $filter;
    /**
     * Specify which bucket keys the facets results should include.
     */
    public \TypedArray\StringArray $includes;
    /**
     * String value specifying linguistic and regional preferences using the [IETF language tag format](https://en.wikipedia.org/wiki/IETF_language_tag), as described in [BCP 47](https://www.rfc-editor.org/info/bcp47/). The format combines language, script, and region using hyphen-separated subtags. For example: `en`, `en-US`, `zh-Hans-SG`.
     */
    public string $language;
    /**
     * Specify whether to count Products (`products`) or Product Variants (`variants`).
     */
    public \CommercetoolsSDK\Enums\SearchFacetCountLevelEnum $level;
    /**
     * Maximum number of buckets to return.
     * Format: int32
     */
    public int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }
    /**
     * Default value to use if the specified field is not present on some Products.
     */
    public string $missing;
    /**
     * Name of the distinct facet to appear in the [ProductSearchFacetResultBucket](ctp:api:type:ProductSearchFacetResultBucket).
     */
    public string $name;
    /**
     * Whether the facet must consider only the Products resulting from the search (`query`) or all the Products (`all`).
     */
    public \CommercetoolsSDK\Enums\SearchFacetScopeEnum $scope;
    public \CommercetoolsSDK\DTOs\Product\SearchFacetDistinctBucketSortExpression $sort;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'field' => is_string($value) ? $this->field = $value : parent::assignMember($name, $value),
            'fieldType' => is_string($value) ? $this->fieldType = \CommercetoolsSDK\Enums\FieldTypeEnum::from($value) : parent::assignMember($name, $value),
            'includes' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->includes = $list : parent::assignMember($name, $value),
            'language' => is_string($value) ? $this->language = $value : parent::assignMember($name, $value),
            'level' => is_string($value) ? $this->level = \CommercetoolsSDK\Enums\SearchFacetCountLevelEnum::from($value) : parent::assignMember($name, $value),
            'limit' => is_int($value) ? $this->limit = $value : parent::assignMember($name, $value),
            'missing' => is_string($value) ? $this->missing = $value : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'scope' => is_string($value) ? $this->scope = \CommercetoolsSDK\Enums\SearchFacetScopeEnum::from($value) : parent::assignMember($name, $value),
            'sort' => $value instanceof \stdClass ? $this->sort = new \CommercetoolsSDK\DTOs\Product\SearchFacetDistinctBucketSortExpression($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
