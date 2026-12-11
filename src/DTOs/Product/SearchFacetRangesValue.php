<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class SearchFacetRangesValue extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'field',
        'name',
        'ranges',
    ];

    /**
     * The [searchable Product field](/api/projects/product-search#searchable-product-fields) to facet on.
     */
    public string $field;
    public \CommercetoolsSDK\Enums\FieldTypeEnum $fieldType;
    public \stdClass $filter;
    /**
     * String value specifying linguistic and regional preferences using the [IETF language tag format](https://en.wikipedia.org/wiki/IETF_language_tag), as described in [BCP 47](https://www.rfc-editor.org/info/bcp47/). The format combines language, script, and region using hyphen-separated subtags. For example: `en`, `en-US`, `zh-Hans-SG`.
     */
    public string $language;
    /**
     * Specify whether to count Products (`products`) or Product Variants (`variants`).
     */
    public \CommercetoolsSDK\Enums\SearchFacetCountLevelEnum $level;
    /**
     * Name of the ranges facet to appear in the [ProductSearchFacetResultBucket](ctp:api:type:ProductSearchFacetResultBucket).
     */
    public string $name;
    /**
     * Define ranges for the facet.
     */
    public \CommercetoolsSDK\Collections\Product\SearchFacetRangesFacetRangeArray $ranges;
    /**
     * Whether the facet must consider only the Products resulting from the search (`query`) or all the Products (`all`).
     */
    public \CommercetoolsSDK\Enums\SearchFacetScopeEnum $scope;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'field' => is_string($value) ? $this->field = $value : parent::assignMember($name, $value),
            'fieldType' => is_string($value) ? $this->fieldType = \CommercetoolsSDK\Enums\FieldTypeEnum::from($value) : parent::assignMember($name, $value),
            'language' => is_string($value) ? $this->language = $value : parent::assignMember($name, $value),
            'level' => is_string($value) ? $this->level = \CommercetoolsSDK\Enums\SearchFacetCountLevelEnum::from($value) : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'ranges' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->ranges = new \CommercetoolsSDK\Collections\Product\SearchFacetRangesFacetRangeArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Product\SearchFacetRangesFacetRange::class)) : parent::assignMember($name, $value),
            'scope' => is_string($value) ? $this->scope = \CommercetoolsSDK\Enums\SearchFacetScopeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
