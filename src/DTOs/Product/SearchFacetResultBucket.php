<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class SearchFacetResultBucket extends \CommercetoolsSDK\DTOs\Product\SearchFacetResult
{
    public const array REQUIRED_FIELDS = [
        'buckets',
        'name',
    ];

    /**
     * Contains results of the facet.
     */
    public \CommercetoolsSDK\Collections\Product\SearchFacetResultBucketEntryArray $buckets;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'buckets' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->buckets = new \CommercetoolsSDK\Collections\Product\SearchFacetResultBucketEntryArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Product\SearchFacetResultBucketEntry::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
