<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Customer\PagedSearch;

final class Response extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'limit',
        'offset',
        'results',
        'total',
    ];

    protected const array VALIDATION = [
        'limit' => [
            'minimum' => 1,
            'maximum' => 100,
            'format' => 'int32',
        ],
        'offset' => [
            'minimum' => 0,
            'maximum' => 9900,
            'format' => 'int32',
        ],
        'total' => [
            'minimum' => 0,
        ],
    ];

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
     * Search result containing the Customers matching the search query.
     */
    public \CommercetoolsSDK\Collections\Customer\SearchResultArray $results;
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
            'limit' => is_int($value) ? $this->limit = $value : parent::assignMember($name, $value),
            'offset' => is_int($value) ? $this->offset = $value : parent::assignMember($name, $value),
            'results' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->results = new \CommercetoolsSDK\Collections\Customer\SearchResultArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Customer\SearchResult::class)) : parent::assignMember($name, $value),
            'total' => is_int($value) ? $this->total = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
