<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\ShippingMethodUpdate;

use \CommercetoolsSDK\DTOs\{
    ShippingMethodAddShippingRateAction, ShippingMethodAddStoreAction, ShippingMethodAddZoneAction,
    ShippingMethodChangeActiveAction, ShippingMethodChangeIsDefaultAction, ShippingMethodChangeNameAction,
    ShippingMethodChangeTaxCategoryAction, ShippingMethodRemoveShippingRateAction, ShippingMethodRemoveStoreAction,
    ShippingMethodRemoveZoneAction, ShippingMethodSetCarrierAction, ShippingMethodSetCustomFieldAction,
    ShippingMethodSetCustomTypeAction, ShippingMethodSetDescriptionAction, ShippingMethodSetKeyAction,
    ShippingMethodSetLocalizedDescriptionAction, ShippingMethodSetLocalizedNameAction, ShippingMethodSetPredicateAction,
    ShippingMethodSetStoresAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['addShippingRate' => ShippingMethodAddShippingRateAction::class, 'addStore' => ShippingMethodAddStoreAction::class, 'addZone' => ShippingMethodAddZoneAction::class, 'changeActive' => ShippingMethodChangeActiveAction::class, 'changeIsDefault' => ShippingMethodChangeIsDefaultAction::class, 'changeName' => ShippingMethodChangeNameAction::class, 'changeTaxCategory' => ShippingMethodChangeTaxCategoryAction::class, 'removeShippingRate' => ShippingMethodRemoveShippingRateAction::class, 'removeStore' => ShippingMethodRemoveStoreAction::class, 'removeZone' => ShippingMethodRemoveZoneAction::class, 'setCarrier' => ShippingMethodSetCarrierAction::class, 'setCustomField' => ShippingMethodSetCustomFieldAction::class, 'setCustomType' => ShippingMethodSetCustomTypeAction::class, 'setDescription' => ShippingMethodSetDescriptionAction::class, 'setKey' => ShippingMethodSetKeyAction::class, 'setLocalizedDescription' => ShippingMethodSetLocalizedDescriptionAction::class, 'setLocalizedName' => ShippingMethodSetLocalizedNameAction::class, 'setPredicate' => ShippingMethodSetPredicateAction::class, 'setStores' => ShippingMethodSetStoresAction::class])]
    protected ShippingMethodAddShippingRateAction|ShippingMethodAddStoreAction|ShippingMethodAddZoneAction|ShippingMethodChangeActiveAction|ShippingMethodChangeIsDefaultAction|ShippingMethodChangeNameAction|ShippingMethodChangeTaxCategoryAction|ShippingMethodRemoveShippingRateAction|ShippingMethodRemoveStoreAction|ShippingMethodRemoveZoneAction|ShippingMethodSetCarrierAction|ShippingMethodSetCustomFieldAction|ShippingMethodSetCustomTypeAction|ShippingMethodSetDescriptionAction|ShippingMethodSetKeyAction|ShippingMethodSetLocalizedDescriptionAction|ShippingMethodSetLocalizedNameAction|ShippingMethodSetPredicateAction|ShippingMethodSetStoresAction $type;
}
