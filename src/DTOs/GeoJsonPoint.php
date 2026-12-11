<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class GeoJsonPoint extends \CommercetoolsSDK\DTOs\GeoJson
{
    public const array REQUIRED_FIELDS = [
        'coordinates',
        'type',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Longitude (stored on index `[0]`) and latitude (stored on index `[1]`) of the [Point](https://datatracker.ietf.org/doc/html/rfc7946#section-3.1.2).
     */
    public \TypedArray\FloatArray $coordinates;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'coordinates' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\FloatArray::class, 'float')) !== null ? $this->coordinates = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
