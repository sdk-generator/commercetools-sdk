<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\GraphQL;

final class ReferenceExistsError extends \CommercetoolsSDK\DTOs\GraphQL\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
    ];

    public \CommercetoolsSDK\Enums\ReferenceTypeId\ReferenceTypeIdEnum $referencedBy;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'referencedBy' => is_string($value) ? $this->referencedBy = \CommercetoolsSDK\Enums\ReferenceTypeId\ReferenceTypeIdEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
