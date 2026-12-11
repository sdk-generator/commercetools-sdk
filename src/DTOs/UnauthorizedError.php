<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class UnauthorizedError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'message',
    ];

    /**
     * Keys of [Stores](ctp:api:type:Store) for which the required permission to modify is missing.
     *
     * This field is returned only for [Cart Discounts](ctp:api:type:CartDiscount).
     */
    public \TypedArray\StringArray $storesWithoutPermission;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'storesWithoutPermission' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->storesWithoutPermission = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
