<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order\Search;

final class Request extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'query',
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
    ];

    /**
     * The maximum number of search results to be returned on one [page](#pagination).
     * Format: int32
     */
    public int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }
    /**
     * The number of search results to be skipped in the response for [pagination](#pagination).
     * Format: int32
     */
    public int $offset {
        set {
            $this->assigning('offset', $value);
            $this->offset = $value;
        }
    }
    public \stdClass $query;
    /**
     * Controls how results to your query are sorted. If not provided, the results are sorted by relevance in descending order.
     */
    public \CommercetoolsSDK\Collections\Order\SearchSortingArray $sort;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'limit' => is_int($value) ? $this->limit = $value : parent::assignMember($name, $value),
            'offset' => is_int($value) ? $this->offset = $value : parent::assignMember($name, $value),
            'sort' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->sort = new \CommercetoolsSDK\Collections\Order\SearchSortingArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Order\SearchSorting::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
