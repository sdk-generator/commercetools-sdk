<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product\Search;

final class Request extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'limit' => [
            'minimum' => 0,
            'maximum' => 100,
            'format' => 'int32',
        ],
        'offset' => [
            'minimum' => 0,
            'maximum' => 10000,
            'format' => 'int32',
        ],
    ];

    /**
     * Set this field to request [facets](/api/projects/product-search#facets).
     */
    public \CommercetoolsSDK\Collections\AndArray $facets;
    /**
     * The maximum number of search results to be returned in one [page](/api/projects/product-search#pagination).
     * Format: int32
     */
    public int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }
    /**
     * If `query` specifies an expression for a Product Variant field,
     * set this to `true` to get additional information for each returned Product about which Product Variants match the search query.
     * For details, see [matching variants](/api/projects/product-search#matching-variants).
     */
    public bool $markMatchingVariants;
    /**
     * The number of search results to be skipped in the response for [pagination](/api/projects/product-search#pagination).
     * Format: int32
     */
    public int $offset {
        set {
            $this->assigning('offset', $value);
            $this->offset = $value;
        }
    }
    public \stdClass $postFilter;
    public \CommercetoolsSDK\DTOs\Product\SearchProjectionParams $productProjectionParameters;
    public \stdClass $query;
    /**
     * Controls how results to your query are [sorted](/api/projects/product-search#sorting).
     * If not provided, the results are sorted by relevance score in descending order.
     */
    public \CommercetoolsSDK\Collections\Search\SortingArray $sort;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'limit' => is_int($value) ? $this->limit = $value : parent::assignMember($name, $value),
            'markMatchingVariants' => is_bool($value) ? $this->markMatchingVariants = $value : parent::assignMember($name, $value),
            'offset' => is_int($value) ? $this->offset = $value : parent::assignMember($name, $value),
            'productProjectionParameters' => $value instanceof \stdClass ? $this->productProjectionParameters = new \CommercetoolsSDK\DTOs\Product\SearchProjectionParams($value) : parent::assignMember($name, $value),
            'sort' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->sort = new \CommercetoolsSDK\Collections\Search\SortingArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Search\Sorting::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
