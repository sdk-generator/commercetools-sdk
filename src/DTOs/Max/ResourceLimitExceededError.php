<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Max;

final class ResourceLimitExceededError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'exceededResource',
        'message',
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
