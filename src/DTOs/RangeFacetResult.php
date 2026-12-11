<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class RangeFacetResult extends \CommercetoolsSDK\DTOs\Facet\Result
{
    public const array REQUIRED_FIELDS = [
        'ranges',
        'type',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Statistical data over values for `date`, `time`, `datetime`, `number`, and `money` type fields.
     */
    public \CommercetoolsSDK\Collections\Facet\RangeArray $ranges;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'ranges' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->ranges = new \CommercetoolsSDK\Collections\Facet\RangeArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Facet\Range::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
