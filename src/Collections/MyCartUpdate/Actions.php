<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\MyCartUpdate;

use \CommercetoolsSDK\DTOs\{
    MyCartAddDiscountCodeAction, MyCartAddItemShippingAddressAction, MyCartAddLineItemAction, MyCartAddPaymentAction,
    MyCartApplyDeltaToLineItemShippingDetailsTargetsAction, MyCartChangeLineItemQuantityAction,
    MyCartChangeLineItemsOrderAction, MyCartChangeTaxModeAction, MyCartRecalculateAction,
    MyCartRemoveDiscountCodeAction, MyCartRemoveItemShippingAddressAction, MyCartRemoveLineItemAction,
    MyCartRemovePaymentAction, MyCartSetBillingAddressAction, MyCartSetBusinessUnitAction, MyCartSetCountryAction,
    MyCartSetCustomFieldAction, MyCartSetCustomTypeAction, MyCartSetCustomerEmailAction,
    MyCartSetDeleteDaysAfterLastModificationAction, MyCartSetLineItemCustomFieldAction,
    MyCartSetLineItemCustomTypeAction, MyCartSetLineItemDistributionChannelAction,
    MyCartSetLineItemShippingDetailsAction, MyCartSetLineItemSupplyChannelAction, MyCartSetLocaleAction,
    MyCartSetShippingAddressAction, MyCartSetShippingMethodAction, MyCartUpdateItemShippingAddressAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['addDiscountCode' => MyCartAddDiscountCodeAction::class, 'addItemShippingAddress' => MyCartAddItemShippingAddressAction::class, 'addLineItem' => MyCartAddLineItemAction::class, 'addPayment' => MyCartAddPaymentAction::class, 'applyDeltaToLineItemShippingDetailsTargets' => MyCartApplyDeltaToLineItemShippingDetailsTargetsAction::class, 'changeLineItemQuantity' => MyCartChangeLineItemQuantityAction::class, 'changeLineItemsOrder' => MyCartChangeLineItemsOrderAction::class, 'changeTaxMode' => MyCartChangeTaxModeAction::class, 'recalculate' => MyCartRecalculateAction::class, 'removeDiscountCode' => MyCartRemoveDiscountCodeAction::class, 'removeItemShippingAddress' => MyCartRemoveItemShippingAddressAction::class, 'removeLineItem' => MyCartRemoveLineItemAction::class, 'removePayment' => MyCartRemovePaymentAction::class, 'setBillingAddress' => MyCartSetBillingAddressAction::class, 'setBusinessUnit' => MyCartSetBusinessUnitAction::class, 'setCountry' => MyCartSetCountryAction::class, 'setCustomField' => MyCartSetCustomFieldAction::class, 'setCustomType' => MyCartSetCustomTypeAction::class, 'setCustomerEmail' => MyCartSetCustomerEmailAction::class, 'setDeleteDaysAfterLastModification' => MyCartSetDeleteDaysAfterLastModificationAction::class, 'setLineItemCustomField' => MyCartSetLineItemCustomFieldAction::class, 'setLineItemCustomType' => MyCartSetLineItemCustomTypeAction::class, 'setLineItemDistributionChannel' => MyCartSetLineItemDistributionChannelAction::class, 'setLineItemShippingDetails' => MyCartSetLineItemShippingDetailsAction::class, 'setLineItemSupplyChannel' => MyCartSetLineItemSupplyChannelAction::class, 'setLocale' => MyCartSetLocaleAction::class, 'setShippingAddress' => MyCartSetShippingAddressAction::class, 'setShippingMethod' => MyCartSetShippingMethodAction::class, 'updateItemShippingAddress' => MyCartUpdateItemShippingAddressAction::class])]
    protected MyCartAddDiscountCodeAction|MyCartAddItemShippingAddressAction|MyCartAddLineItemAction|MyCartAddPaymentAction|MyCartApplyDeltaToLineItemShippingDetailsTargetsAction|MyCartChangeLineItemQuantityAction|MyCartChangeLineItemsOrderAction|MyCartChangeTaxModeAction|MyCartRecalculateAction|MyCartRemoveDiscountCodeAction|MyCartRemoveItemShippingAddressAction|MyCartRemoveLineItemAction|MyCartRemovePaymentAction|MyCartSetBillingAddressAction|MyCartSetBusinessUnitAction|MyCartSetCountryAction|MyCartSetCustomFieldAction|MyCartSetCustomTypeAction|MyCartSetCustomerEmailAction|MyCartSetDeleteDaysAfterLastModificationAction|MyCartSetLineItemCustomFieldAction|MyCartSetLineItemCustomTypeAction|MyCartSetLineItemDistributionChannelAction|MyCartSetLineItemShippingDetailsAction|MyCartSetLineItemSupplyChannelAction|MyCartSetLocaleAction|MyCartSetShippingAddressAction|MyCartSetShippingMethodAction|MyCartUpdateItemShippingAddressAction $type;
}
