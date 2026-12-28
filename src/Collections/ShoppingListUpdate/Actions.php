<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\ShoppingListUpdate;

use \CommercetoolsSDK\DTOs\{
    ShoppingListAddLineItemAction, ShoppingListAddTextLineItemAction, ShoppingListChangeLineItemQuantityAction,
    ShoppingListChangeLineItemsOrderAction, ShoppingListChangeNameAction, ShoppingListChangeTextLineItemNameAction,
    ShoppingListChangeTextLineItemQuantityAction, ShoppingListChangeTextLineItemsOrderAction,
    ShoppingListRemoveLineItemAction, ShoppingListRemoveTextLineItemAction, ShoppingListSetAnonymousIdAction,
    ShoppingListSetBusinessUnitAction, ShoppingListSetCustomFieldAction, ShoppingListSetCustomTypeAction,
    ShoppingListSetCustomerAction, ShoppingListSetDeleteDaysAfterLastModificationAction,
    ShoppingListSetDescriptionAction, ShoppingListSetKeyAction, ShoppingListSetLineItemCustomFieldAction,
    ShoppingListSetLineItemCustomTypeAction, ShoppingListSetSlugAction, ShoppingListSetStoreAction,
    ShoppingListSetTextLineItemCustomFieldAction, ShoppingListSetTextLineItemCustomTypeAction,
    ShoppingListSetTextLineItemDescriptionAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['addLineItem' => ShoppingListAddLineItemAction::class, 'addTextLineItem' => ShoppingListAddTextLineItemAction::class, 'changeLineItemQuantity' => ShoppingListChangeLineItemQuantityAction::class, 'changeLineItemsOrder' => ShoppingListChangeLineItemsOrderAction::class, 'changeName' => ShoppingListChangeNameAction::class, 'changeTextLineItemName' => ShoppingListChangeTextLineItemNameAction::class, 'changeTextLineItemQuantity' => ShoppingListChangeTextLineItemQuantityAction::class, 'changeTextLineItemsOrder' => ShoppingListChangeTextLineItemsOrderAction::class, 'removeLineItem' => ShoppingListRemoveLineItemAction::class, 'removeTextLineItem' => ShoppingListRemoveTextLineItemAction::class, 'setAnonymousId' => ShoppingListSetAnonymousIdAction::class, 'setBusinessUnit' => ShoppingListSetBusinessUnitAction::class, 'setCustomField' => ShoppingListSetCustomFieldAction::class, 'setCustomType' => ShoppingListSetCustomTypeAction::class, 'setCustomer' => ShoppingListSetCustomerAction::class, 'setDeleteDaysAfterLastModification' => ShoppingListSetDeleteDaysAfterLastModificationAction::class, 'setDescription' => ShoppingListSetDescriptionAction::class, 'setKey' => ShoppingListSetKeyAction::class, 'setLineItemCustomField' => ShoppingListSetLineItemCustomFieldAction::class, 'setLineItemCustomType' => ShoppingListSetLineItemCustomTypeAction::class, 'setSlug' => ShoppingListSetSlugAction::class, 'setStore' => ShoppingListSetStoreAction::class, 'setTextLineItemCustomField' => ShoppingListSetTextLineItemCustomFieldAction::class, 'setTextLineItemCustomType' => ShoppingListSetTextLineItemCustomTypeAction::class, 'setTextLineItemDescription' => ShoppingListSetTextLineItemDescriptionAction::class])]
    protected ShoppingListAddLineItemAction|ShoppingListAddTextLineItemAction|ShoppingListChangeLineItemQuantityAction|ShoppingListChangeLineItemsOrderAction|ShoppingListChangeNameAction|ShoppingListChangeTextLineItemNameAction|ShoppingListChangeTextLineItemQuantityAction|ShoppingListChangeTextLineItemsOrderAction|ShoppingListRemoveLineItemAction|ShoppingListRemoveTextLineItemAction|ShoppingListSetAnonymousIdAction|ShoppingListSetBusinessUnitAction|ShoppingListSetCustomFieldAction|ShoppingListSetCustomTypeAction|ShoppingListSetCustomerAction|ShoppingListSetDeleteDaysAfterLastModificationAction|ShoppingListSetDescriptionAction|ShoppingListSetKeyAction|ShoppingListSetLineItemCustomFieldAction|ShoppingListSetLineItemCustomTypeAction|ShoppingListSetSlugAction|ShoppingListSetStoreAction|ShoppingListSetTextLineItemCustomFieldAction|ShoppingListSetTextLineItemCustomTypeAction|ShoppingListSetTextLineItemDescriptionAction $type;
}
