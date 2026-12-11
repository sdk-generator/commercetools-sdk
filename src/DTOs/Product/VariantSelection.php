<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

/**
 * Polymorphic base type for Product Variant Selections. The actual type is determined by the `type` field.
 */
class VariantSelection extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'type';
    public const array DISCRIMINATOR_MAPPING = [
        'ProductVariantSelectionExclusion' => 'CommercetoolsSDK\\DTOs\\Product\\VariantSelectionExclusion',
        'ProductVariantSelectionIncludeAllExcept' => 'CommercetoolsSDK\\DTOs\\Product\\VariantSelectionIncludeAllExcept',
        'ProductVariantSelectionIncludeOnly' => 'CommercetoolsSDK\\DTOs\\Product\\VariantSelectionIncludeOnly',
        'ProductVariantSelectionInclusion' => 'CommercetoolsSDK\\DTOs\\Product\\VariantSelectionInclusion',
        'exclusion' => 'CommercetoolsSDK\\DTOs\\Product\\VariantSelectionExclusion',
        'includeAllExcept' => 'CommercetoolsSDK\\DTOs\\Product\\VariantSelectionIncludeAllExcept',
        'includeOnly' => 'CommercetoolsSDK\\DTOs\\Product\\VariantSelectionIncludeOnly',
        'inclusion' => 'CommercetoolsSDK\\DTOs\\Product\\VariantSelectionInclusion',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\Enums\VariantSelectionTypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'type' => is_string($value) ? $this->type = \CommercetoolsSDK\Enums\VariantSelectionTypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
