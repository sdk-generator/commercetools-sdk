<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product\PagedSearch;

final class Response extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'facets',
        'limit',
        'offset',
        'results',
        'total',
    ];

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
        'total' => [
            'minimum' => 0,
        ],
    ];

    /**
     * Results for [facets](/api/projects/product-search#facets) when requested.
     */
    public \CommercetoolsSDK\Collections\Product\SearchFacetResultArray $facets;
    /**
     * Number of [results requested](/api/general-concepts#limit).
     * Format: int32
     */
    public int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }
    /**
     * Number of [elements skipped](/api/general-concepts#offset).
     * Format: int32
     */
    public int $offset {
        set {
            $this->assigning('offset', $value);
            $this->offset = $value;
        }
    }
    /**
     * Search result containing the Products matching the search query.
     */
    public \CommercetoolsSDK\Collections\Product\SearchResultArray $results;
    /**
     * Total number of results matching the query.
     * Format: int64
     */
    public int $total {
        set {
            $this->assigning('total', $value);
            $this->total = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'facets' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->facets = new \CommercetoolsSDK\Collections\Product\SearchFacetResultArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Product\SearchFacetResult::class)) : parent::assignMember($name, $value),
            'limit' => is_int($value) ? $this->limit = $value : parent::assignMember($name, $value),
            'offset' => is_int($value) ? $this->offset = $value : parent::assignMember($name, $value),
            'results' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->results = new \CommercetoolsSDK\Collections\Product\SearchResultArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Product\SearchResult::class)) : parent::assignMember($name, $value),
            'total' => is_int($value) ? $this->total = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
