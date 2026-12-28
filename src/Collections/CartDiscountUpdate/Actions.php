<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\CartDiscountUpdate;

use \CommercetoolsSDK\DTOs\{
    CartDiscountAddStoreAction, CartDiscountChangeCartPredicateAction, CartDiscountChangeIsActiveAction,
    CartDiscountChangeNameAction, CartDiscountChangeRequiresDiscountCodeAction, CartDiscountChangeSortOrderAction,
    CartDiscountChangeStackingModeAction, CartDiscountChangeTargetAction, CartDiscountChangeValueAction,
    CartDiscountRemoveStoreAction, CartDiscountSetCustomFieldAction, CartDiscountSetCustomTypeAction,
    CartDiscountSetDescriptionAction, CartDiscountSetDiscountGroupAction, CartDiscountSetKeyAction,
    CartDiscountSetRecurringOrderScopeAction, CartDiscountSetStoresAction, CartDiscountSetValidFromAction,
    CartDiscountSetValidFromAndUntilAction, CartDiscountSetValidUntilAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['addStore' => CartDiscountAddStoreAction::class, 'changeCartPredicate' => CartDiscountChangeCartPredicateAction::class, 'changeIsActive' => CartDiscountChangeIsActiveAction::class, 'changeName' => CartDiscountChangeNameAction::class, 'changeRequiresDiscountCode' => CartDiscountChangeRequiresDiscountCodeAction::class, 'changeSortOrder' => CartDiscountChangeSortOrderAction::class, 'changeStackingMode' => CartDiscountChangeStackingModeAction::class, 'changeTarget' => CartDiscountChangeTargetAction::class, 'changeValue' => CartDiscountChangeValueAction::class, 'removeStore' => CartDiscountRemoveStoreAction::class, 'setCustomField' => CartDiscountSetCustomFieldAction::class, 'setCustomType' => CartDiscountSetCustomTypeAction::class, 'setDescription' => CartDiscountSetDescriptionAction::class, 'setDiscountGroup' => CartDiscountSetDiscountGroupAction::class, 'setKey' => CartDiscountSetKeyAction::class, 'setRecurringOrderScope' => CartDiscountSetRecurringOrderScopeAction::class, 'setStores' => CartDiscountSetStoresAction::class, 'setValidFrom' => CartDiscountSetValidFromAction::class, 'setValidFromAndUntil' => CartDiscountSetValidFromAndUntilAction::class, 'setValidUntil' => CartDiscountSetValidUntilAction::class])]
    protected CartDiscountAddStoreAction|CartDiscountChangeCartPredicateAction|CartDiscountChangeIsActiveAction|CartDiscountChangeNameAction|CartDiscountChangeRequiresDiscountCodeAction|CartDiscountChangeSortOrderAction|CartDiscountChangeStackingModeAction|CartDiscountChangeTargetAction|CartDiscountChangeValueAction|CartDiscountRemoveStoreAction|CartDiscountSetCustomFieldAction|CartDiscountSetCustomTypeAction|CartDiscountSetDescriptionAction|CartDiscountSetDiscountGroupAction|CartDiscountSetKeyAction|CartDiscountSetRecurringOrderScopeAction|CartDiscountSetStoresAction|CartDiscountSetValidFromAction|CartDiscountSetValidFromAndUntilAction|CartDiscountSetValidUntilAction $type;
}
