<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class SearchFacetDistinctBucketSortExpression extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'by',
        'order',
    ];

    public \CommercetoolsSDK\Enums\SearchFacetDistinctBucketSortByEnum $by;
    public \CommercetoolsSDK\Enums\SearchSortOrderEnum $order;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'by' => is_string($value) ? $this->by = \CommercetoolsSDK\Enums\SearchFacetDistinctBucketSortByEnum::from($value) : parent::assignMember($name, $value),
            'order' => is_string($value) ? $this->order = \CommercetoolsSDK\Enums\SearchSortOrderEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
