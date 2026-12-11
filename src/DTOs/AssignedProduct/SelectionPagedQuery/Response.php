<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\AssignedProduct\SelectionPagedQuery;

/**
 * [PagedQueryResult](/general-concepts#pagedqueryresult) containing an array of [AssignedProductSelection](ctp:api:type:AssignedProductSelection).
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
     * References to ProductSelection that are assigned to the Product.
     */
    public \CommercetoolsSDK\Collections\AssignedProduct\SelectionArray $results;
    /**
     * Total number of results matching the query.
     * Present only when the `withTotal` query parameter is set to `true`.
     * This number is an estimation that is not [strongly consistent](/api/general-concepts#strong-consistency).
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
            'results' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->results = new \CommercetoolsSDK\Collections\AssignedProduct\SelectionArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\AssignedProduct\Selection::class)) : parent::assignMember($name, $value),
            'total' => is_int($value) ? $this->total = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
