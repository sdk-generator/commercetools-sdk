<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\GraphQL;

final class ProjectNotConfiguredForLanguagesError extends \CommercetoolsSDK\DTOs\GraphQL\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
    ];

    /**
     * Languages configured for the Store.
     */
    public \TypedArray\StringArray $languages;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'languages' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->languages = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
