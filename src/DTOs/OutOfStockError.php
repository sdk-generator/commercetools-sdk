<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class OutOfStockError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'lineItems',
        'message',
        'skus',
    ];

    /**
     * Unique identifiers of the Line Items that are out of stock.
     */
    public \TypedArray\StringArray $lineItems;
    /**
     * SKUs of the Line Items that are out of stock.
     */
    public \TypedArray\StringArray $skus;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'lineItems' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->lineItems = $list : parent::assignMember($name, $value),
            'skus' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->skus = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
