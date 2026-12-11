<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Attribute;

final class ReferenceType extends \CommercetoolsSDK\DTOs\Attribute\Type
{
    public const array REQUIRED_FIELDS = [
        'name',
        'referenceTypeId',
    ];

    public \CommercetoolsSDK\Enums\ReferenceTypeId\AttributeEnum $referenceTypeId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'referenceTypeId' => is_string($value) ? $this->referenceTypeId = \CommercetoolsSDK\Enums\ReferenceTypeId\AttributeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
