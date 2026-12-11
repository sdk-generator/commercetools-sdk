<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

final class ShoppingListChangeLineItemsOrderAction extends \CommercetoolsSDK\DTOs\My\ShoppingListUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'lineItemOrder',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * All existing [ShoppingListLineItem](ctp:api:type:ShoppingListLineItem) `id`s of the [ShoppingList](ctp:api:type:ShoppingList) in the desired new order.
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
