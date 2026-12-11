<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Price;

final class ChangedError extends \CommercetoolsSDK\DTOs\ErrorObject
{
    public const array REQUIRED_FIELDS = [
        'code',
        'lineItems',
        'message',
        'shipping',
    ];

    /**
     * Unique identifiers of the Line Items for which the Price or [TaxRate](ctp:api:type:TaxRate) has changed.
     */
    public \TypedArray\StringArray $lineItems;
    /**
     * Whether the [ShippingRate](ctp:api:type:ShippingRate) has changed.
     */
    public bool $shipping;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'lineItems' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->lineItems = $list : parent::assignMember($name, $value),
            'shipping' => is_bool($value) ? $this->shipping = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
