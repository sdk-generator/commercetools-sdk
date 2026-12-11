<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\My;

final class ShoppingListChangeTextLineItemsOrderAction extends \CommercetoolsSDK\DTOs\My\ShoppingListUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'textLineItemOrder',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * All existing [TextLineItem](ctp:api:type:TextLineItem) `id`s in the desired new order.
     */
    public \TypedArray\StringArray $textLineItemOrder;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'textLineItemOrder' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->textLineItemOrder = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
