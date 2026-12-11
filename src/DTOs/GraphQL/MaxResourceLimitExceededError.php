<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\GraphQL;

final class MaxResourceLimitExceededError extends \CommercetoolsSDK\DTOs\GraphQL\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'exceededResource',
    ];

    public \CommercetoolsSDK\Enums\ReferenceTypeId\ReferenceTypeIdEnum $exceededResource;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'exceededResource' => is_string($value) ? $this->exceededResource = \CommercetoolsSDK\Enums\ReferenceTypeId\ReferenceTypeIdEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
