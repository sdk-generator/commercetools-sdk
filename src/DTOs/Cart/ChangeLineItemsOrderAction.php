<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class ChangeLineItemsOrderAction extends \CommercetoolsSDK\DTOs\Cart\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'lineItemOrder',
    ];

    /**
     * All existing [LineItem](ctp:api:type:LineItem) `id`s in the desired new order.
     */
    public \TypedArray\StringArray $lineItemOrder;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'lineItemOrder' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->lineItemOrder = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
