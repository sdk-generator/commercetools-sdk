<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class SearchMatchingVariants extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'allMatched',
        'matchedVariants',
    ];

    /**
     * Whether all Variants of the returned Product match the search query, or if search query does not specify any expression for a [Product Variant field](/api/projects/product-search#field-levels).
     *
     * `false` if only a subset of the Product Variants match the search query.
     *
     * Is always `false` for query expressions on Product Variant fields.
     */
    public bool $allMatched;
    /**
     * Identifiers of the Product Variants that match the search query.
     *
     * Empty if all Product Variants of the returned Product match.
     */
    public \CommercetoolsSDK\Collections\Product\SearchMatchingVariantEntryArray $matchedVariants;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'allMatched' => is_bool($value) ? $this->allMatched = $value : parent::assignMember($name, $value),
            'matchedVariants' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->matchedVariants = new \CommercetoolsSDK\Collections\Product\SearchMatchingVariantEntryArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Product\SearchMatchingVariantEntry::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
