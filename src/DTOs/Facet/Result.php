<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Facet;

class Result extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'type';
    public const array DISCRIMINATOR_MAPPING = [
        'FilteredFacetResult' => 'CommercetoolsSDK\\DTOs\\FilteredFacetResult',
        'RangeFacetResult' => 'CommercetoolsSDK\\DTOs\\RangeFacetResult',
        'TermFacetResult' => 'CommercetoolsSDK\\DTOs\\TermFacetResult',
        'filter' => 'CommercetoolsSDK\\DTOs\\FilteredFacetResult',
        'range' => 'CommercetoolsSDK\\DTOs\\RangeFacetResult',
        'terms' => 'CommercetoolsSDK\\DTOs\\TermFacetResult',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\Enums\TypesEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'type' => is_string($value) ? $this->type = \CommercetoolsSDK\Enums\TypesEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
