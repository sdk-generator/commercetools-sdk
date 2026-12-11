<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

class SelectionType extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public const string DISCRIMINATOR_BASE = self::class;
    public const string DISCRIMINATOR_PROPERTY = 'type';
    public const array DISCRIMINATOR_MAPPING = [
        'IndividualExclusionProductSelectionType' => 'CommercetoolsSDK\\DTOs\\IndividualExclusionProductSelectionType',
        'IndividualProductSelectionType' => 'CommercetoolsSDK\\DTOs\\IndividualProductSelectionType',
        'individual' => 'CommercetoolsSDK\\DTOs\\IndividualProductSelectionType',
        'individualExclusion' => 'CommercetoolsSDK\\DTOs\\IndividualExclusionProductSelectionType',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\Enums\SelectionTypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'type' => is_string($value) ? $this->type = \CommercetoolsSDK\Enums\SelectionTypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
