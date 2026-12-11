<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\BusinessUnit;

final class TypeSetMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'oldUnitType',
        'type',
        'unitType',
    ];

    public \CommercetoolsSDK\DTOs\BusinessUnit\KeyReference $oldParentUnit;
    public \CommercetoolsSDK\Enums\Type\BusinessUnitEnum $oldUnitType;
    public \CommercetoolsSDK\DTOs\BusinessUnit\KeyReference $parentUnit;
    public \CommercetoolsSDK\Enums\Type\BusinessUnitEnum $unitType;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'oldParentUnit' => $value instanceof \stdClass ? $this->oldParentUnit = new \CommercetoolsSDK\DTOs\BusinessUnit\KeyReference($value) : parent::assignMember($name, $value),
            'oldUnitType' => is_string($value) ? $this->oldUnitType = \CommercetoolsSDK\Enums\Type\BusinessUnitEnum::from($value) : parent::assignMember($name, $value),
            'parentUnit' => $value instanceof \stdClass ? $this->parentUnit = new \CommercetoolsSDK\DTOs\BusinessUnit\KeyReference($value) : parent::assignMember($name, $value),
            'unitType' => is_string($value) ? $this->unitType = \CommercetoolsSDK\Enums\Type\BusinessUnitEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
