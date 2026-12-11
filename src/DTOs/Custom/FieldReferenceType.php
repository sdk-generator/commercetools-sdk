<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Custom;

final class FieldReferenceType extends \CommercetoolsSDK\DTOs\Field\Type
{
    public const array REQUIRED_FIELDS = [
        'name',
        'referenceTypeId',
    ];

    public \CommercetoolsSDK\Enums\FieldReferenceValueEnum $referenceTypeId;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'referenceTypeId' => is_string($value) ? $this->referenceTypeId = \CommercetoolsSDK\Enums\FieldReferenceValueEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
