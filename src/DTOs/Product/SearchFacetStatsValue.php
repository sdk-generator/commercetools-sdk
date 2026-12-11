<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class SearchFacetStatsValue extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'field',
        'name',
    ];

    /**
     * The [searchable Product field](/api/projects/product-search#searchable-product-fields) to facet on.
     */
    public string $field;
    public \CommercetoolsSDK\Enums\FieldTypeEnum $fieldType;
    public \stdClass $filter;
    /**
     * Name of the stats facet to appear in the [ProductSearchFacetResultStats](ctp:api:type:ProductSearchFacetResultStats).
     */
    public string $name;
    /**
     * Whether the facet must consider only the Products resulting from the search (`query`) or all the Products (`all`).
     */
    public \CommercetoolsSDK\Enums\SearchFacetScopeEnum $scope;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'field' => is_string($value) ? $this->field = $value : parent::assignMember($name, $value),
            'fieldType' => is_string($value) ? $this->fieldType = \CommercetoolsSDK\Enums\FieldTypeEnum::from($value) : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'scope' => is_string($value) ? $this->scope = \CommercetoolsSDK\Enums\SearchFacetScopeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
