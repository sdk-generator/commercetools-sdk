<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StandalonePrice\PagedQuery;

/**
 * [PagedQueryResult](/general-concepts#pagedqueryresult) with `results` containing an array of [StandalonePrice](ctp:api:type:StandalonePrice).
 */
final class Response extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'count',
        'limit',
        'offset',
        'results',
    ];

    /**
     * Actual number of results returned.
     * Format: int64
     */
    public int $count;
    /**
     * Number of requested results.
     * Format: int64
     */
    public int $limit;
    /**
     * Offset supplied by the client or server default. It is the number of elements skipped, not a page number.
     * Format: int64
     */
    public int $offset;
    /**
     * [StandalonePrices](ctp:api:type:StandalonePrice) matching the query.
     */
    public \CommercetoolsSDK\Collections\StandalonePriceArray $results;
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
            'total' => is_int($value) ? $this->total = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
