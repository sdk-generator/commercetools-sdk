<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Variant\PagedQuery;

/**
 * [PagedQueryResult](/api/general-concepts#pagedqueryresult) with results containing an array of [Variant](ctp:api:type:Variant).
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
            'maximum' => 10000,
        ],
    ];

    /**
     * Actual number of results returned.
     * Format: int64
     */
    public int $count;
    /**
     * Number of [results requested](/api/general-concepts#limit).
     * Format: int64
     */
    public int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }
    /**
     * Number of [elements skipped](/api/general-concepts#offset).
     * Format: int64
     */
    public int $offset {
        set {
            $this->assigning('offset', $value);
            $this->offset = $value;
        }
    }
    /**
     * [Variants](ctp:api:type:Variant) matching the query.
     */
    public \CommercetoolsSDK\Collections\VariantArray $results;
    /**
     * Total number of results matching the query.
     * This number is an estimation that is not [strongly consistent](/api/general-concepts#strong-consistency).
     * This field is returned by default.
     * Unless absolutely necessary, use the query parameter `withTotal=false` to improve performance by deactivating the calculation of this field.
     * When the results are filtered with a [Query Predicate](/api/predicates/query), `total` is subject to a [limit](/api/limits#queries).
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
