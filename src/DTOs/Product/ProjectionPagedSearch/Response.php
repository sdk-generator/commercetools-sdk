<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product\ProjectionPagedSearch;

/**
 * The response returned to a [Product Projection Search](/api/projects/product-projection-search#product-projection-search) request.
 * The object contains the [query results](/api/projects/product-projection-search#query-results) with Product Projections where at least one ProductVariant matches the search query, as well as the [facet results](/api/projects/product-projection-search#facet-results), if requested.
 */
final class Response extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'count',
        'limit',
        'offset',
        'results',
    ];

    protected const array VALIDATION = [
        'limit' => [
            'minimum' => 0,
            'maximum' => 500,
        ],
        'offset' => [
            'minimum' => 0,
            'maximum' => 10000,
        ],
    ];

    /**
     * Actual number of results returned.
     * Format: int64
     */
    public int $count;
    public \CommercetoolsSDK\DTOs\Facet\Results $facets;
    /**
     * The maximum number of results returned on a [page](/api/projects/product-projection-search#pagination).
     * Format: int64
     */
    public int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }
    /**
     * The starting point for the retrieved [paginated](/api/projects/product-projection-search#pagination) result.
     * Format: int64
     */
    public int $offset {
        set {
            $this->assigning('offset', $value);
            $this->offset = $value;
        }
    }
    /**
     * [ProductProjections](ctp:api:type:ProductProjection) where at least one [ProductVariant](ctp:api:type:ProductVariant) matches the search query, provided with the `text.{language}` and/or `filter.query` or `filter` query parameter.
     * If the query parameter `markMatchingVariants=true` was provided with the request, the [matching variants](/api/projects/product-projection-search#matching-variants) are marked as such.
     */
    public \CommercetoolsSDK\Collections\Product\ProjectionArray $results;
    /**
     * Total number of results matching the query.
     * Format: int64
     */
    public int $total;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'count' => is_int($value) ? $this->count = $value : parent::assignMember($name, $value),
            'limit' => is_int($value) ? $this->limit = $value : parent::assignMember($name, $value),
            'offset' => is_int($value) ? $this->offset = $value : parent::assignMember($name, $value),
            'total' => is_int($value) ? $this->total = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
