<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\BusinessUnit;

final class SetUnitTypeAction extends \CommercetoolsSDK\DTOs\BusinessUnit\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'unitType',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\BusinessUnit\ResourceIdentifier $parentUnit;
    public \CommercetoolsSDK\Enums\Type\BusinessUnitEnum $unitType;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'unitType' => is_string($value) ? $this->unitType = \CommercetoolsSDK\Enums\Type\BusinessUnitEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
