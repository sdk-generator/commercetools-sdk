<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * Each query endpoint returns a paged query response containing the actual resources matching the query predicate plus information about [pagination](#pagination).
 * This documents the fields all query responses have in common, for specific response types, see the respective API reference pages.
 */
final class PagedQueryResponse extends \SDKGenerator\Runtime\DTO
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
     * Object containing supplementary information about the results.
     */
    public \stdClass $meta;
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
     * The resources matching the query predicate.
     * Each query endpoint returns resources of its specific type.
     */
    public \CommercetoolsSDK\Collections\Base\ResourceArray $results;
    /**
     * Total number of results matching the query.
     * This number is an estimation that is not [strongly consistent](/api/general-concepts#strong-consistency).
     * This field is returned by default.
     * For improved performance, calculating this field can be deactivated by using the query parameter `withTotal=false`.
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
            'results' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->results = new \CommercetoolsSDK\Collections\Base\ResourceArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Base\Resource::class)) : parent::assignMember($name, $value),
            'total' => is_int($value) ? $this->total = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
