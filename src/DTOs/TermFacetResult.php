<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class TermFacetResult extends \CommercetoolsSDK\DTOs\Facet\Result
{
    public const array REQUIRED_FIELDS = [
        'dataType',
        'missing',
        'other',
        'terms',
        'total',
        'type',
    ];

    protected const array VALIDATION = [
        'terms' => [
            'maxItems' => 200,
        ],
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\Enums\TermFacetResultTypeEnum $dataType;
    /**
     * Number of [ProductVariants](ctp:api:type:ProductVariant) that have no value for the specified [term facet expression](/api/projects/product-projection-search#term-facet-expression).
     * Format: int64
     */
    public int $missing;
    /**
     * Number of terms not represented in this object (such as the number of terms beyond the [limit](/limits#product-projection-search)).
     * Format: int64
     */
    public int $other;
    /**
     * Values for the field specified in [term facet expression](/api/projects/product-projection-search#term-facet-expression) for which at least one [ProductVariant](ctp:api:type:ProductVariant) could be found.
     *
     * By default, facet terms are returned in a descending order of their `count`.
     *
     * If the term facet expression specifies to count [Products](ctp:api:type:Product) through the `counting products` [extension](/projects/product-projection-search#counting-products), then facet terms are returned in a descending order of their `productCount`.
     */
    public \CommercetoolsSDK\Collections\Facet\TermArray $terms {
        set {
            $this->assigning('terms', $value);
            $this->terms = $value;
        }
    }
    /**
     * Number of terms matching the [term facet expression](/api/projects/product-projection-search#term-facet-expression).
     *
     * - If the expression refers to Product fields like `categories.id` and `reviewRatingStatistics.count`, the value represents the number of Products.
     * - If the expression is defined for fields specific to Product Variants, for example, `variants.attributes.{name}`, the value represents the number of Product Variants matching the expression.
     * Format: int64
     */
    public int $total;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'dataType' => is_string($value) ? $this->dataType = \CommercetoolsSDK\Enums\TermFacetResultTypeEnum::from($value) : parent::assignMember($name, $value),
            'missing' => is_int($value) ? $this->missing = $value : parent::assignMember($name, $value),
            'other' => is_int($value) ? $this->other = $value : parent::assignMember($name, $value),
            'terms' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->terms = new \CommercetoolsSDK\Collections\Facet\TermArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Facet\Term::class)) : parent::assignMember($name, $value),
            'total' => is_int($value) ? $this->total = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
