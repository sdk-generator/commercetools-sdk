<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order\PagedSearch;

final class Response extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'hits',
        'total',
    ];

    protected const array VALIDATION = [
        'limit' => [
            'minimum' => 0,
            'maximum' => 100,
        ],
    ];

    /**
     * Actual results.
     */
    public \CommercetoolsSDK\Collections\HitArray $hits;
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
    public int $offset;
    /**
     * Total number of results matching the query.
     * Format: int64
     */
    public int $total;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'hits' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->hits = new \CommercetoolsSDK\Collections\HitArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Hit::class)) : parent::assignMember($name, $value),
            'limit' => is_int($value) ? $this->limit = $value : parent::assignMember($name, $value),
            'offset' => is_int($value) ? $this->offset = $value : parent::assignMember($name, $value),
            'total' => is_int($value) ? $this->total = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
