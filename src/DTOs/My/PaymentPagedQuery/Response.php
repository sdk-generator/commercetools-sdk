<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My\PaymentPagedQuery;

/**
 * [PagedQueryResult](/api/general-concepts#pagedqueryresult) with `results` containing an array of [MyPayment](ctp:api:type:MyPayment).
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
     * [MyPayments](ctp:api:type:MyPayment) matching the query.
     */
    public \CommercetoolsSDK\Collections\My\PaymentArray $results;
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
            'results' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->results = new \CommercetoolsSDK\Collections\My\PaymentArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\My\Payment::class)) : parent::assignMember($name, $value),
            'total' => is_int($value) ? $this->total = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
