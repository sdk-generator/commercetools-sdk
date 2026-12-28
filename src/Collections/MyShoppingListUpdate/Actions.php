<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\MyShoppingListUpdate;

use \CommercetoolsSDK\DTOs\{
    MyShoppingListAddLineItemAction, MyShoppingListAddTextLineItemAction, MyShoppingListChangeLineItemQuantityAction,
    MyShoppingListChangeLineItemsOrderAction, MyShoppingListChangeNameAction,
    MyShoppingListChangeTextLineItemNameAction, MyShoppingListChangeTextLineItemQuantityAction,
    MyShoppingListChangeTextLineItemsOrderAction, MyShoppingListRemoveLineItemAction,
    MyShoppingListRemoveTextLineItemAction, MyShoppingListSetCustomFieldAction, MyShoppingListSetCustomTypeAction,
    MyShoppingListSetDeleteDaysAfterLastModificationAction, MyShoppingListSetDescriptionAction,
    MyShoppingListSetLineItemCustomFieldAction, MyShoppingListSetLineItemCustomTypeAction,
    MyShoppingListSetTextLineItemCustomFieldAction, MyShoppingListSetTextLineItemCustomTypeAction,
    MyShoppingListSetTextLineItemDescriptionAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['addLineItem' => MyShoppingListAddLineItemAction::class, 'addTextLineItem' => MyShoppingListAddTextLineItemAction::class, 'changeLineItemQuantity' => MyShoppingListChangeLineItemQuantityAction::class, 'changeLineItemsOrder' => MyShoppingListChangeLineItemsOrderAction::class, 'changeName' => MyShoppingListChangeNameAction::class, 'changeTextLineItemName' => MyShoppingListChangeTextLineItemNameAction::class, 'changeTextLineItemQuantity' => MyShoppingListChangeTextLineItemQuantityAction::class, 'changeTextLineItemsOrder' => MyShoppingListChangeTextLineItemsOrderAction::class, 'removeLineItem' => MyShoppingListRemoveLineItemAction::class, 'removeTextLineItem' => MyShoppingListRemoveTextLineItemAction::class, 'setCustomField' => MyShoppingListSetCustomFieldAction::class, 'setCustomType' => MyShoppingListSetCustomTypeAction::class, 'setDeleteDaysAfterLastModification' => MyShoppingListSetDeleteDaysAfterLastModificationAction::class, 'setDescription' => MyShoppingListSetDescriptionAction::class, 'setLineItemCustomField' => MyShoppingListSetLineItemCustomFieldAction::class, 'setLineItemCustomType' => MyShoppingListSetLineItemCustomTypeAction::class, 'setTextLineItemCustomField' => MyShoppingListSetTextLineItemCustomFieldAction::class, 'setTextLineItemCustomType' => MyShoppingListSetTextLineItemCustomTypeAction::class, 'setTextLineItemDescription' => MyShoppingListSetTextLineItemDescriptionAction::class])]
    protected MyShoppingListAddLineItemAction|MyShoppingListAddTextLineItemAction|MyShoppingListChangeLineItemQuantityAction|MyShoppingListChangeLineItemsOrderAction|MyShoppingListChangeNameAction|MyShoppingListChangeTextLineItemNameAction|MyShoppingListChangeTextLineItemQuantityAction|MyShoppingListChangeTextLineItemsOrderAction|MyShoppingListRemoveLineItemAction|MyShoppingListRemoveTextLineItemAction|MyShoppingListSetCustomFieldAction|MyShoppingListSetCustomTypeAction|MyShoppingListSetDeleteDaysAfterLastModificationAction|MyShoppingListSetDescriptionAction|MyShoppingListSetLineItemCustomFieldAction|MyShoppingListSetLineItemCustomTypeAction|MyShoppingListSetTextLineItemCustomFieldAction|MyShoppingListSetTextLineItemCustomTypeAction|MyShoppingListSetTextLineItemDescriptionAction $type;
}
