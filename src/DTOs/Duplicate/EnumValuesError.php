<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Duplicate;

final class EnumValuesError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'duplicates',
        'message',
    ];

    /**
     * Duplicate keys.
     */
    public \TypedArray\StringArray $duplicates;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'duplicates' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->duplicates = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
