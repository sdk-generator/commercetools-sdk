<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\InventoryEntryUpdate;

use \CommercetoolsSDK\DTOs\{
    InventoryEntryAddQuantityAction, InventoryEntryChangeQuantityAction, InventoryEntryRemoveQuantityAction,
    InventoryEntrySetCustomFieldAction, InventoryEntrySetCustomTypeAction, InventoryEntrySetExpectedDeliveryAction,
    InventoryEntrySetInventoryLimitsAction, InventoryEntrySetKeyAction, InventoryEntrySetReorderPointAction,
    InventoryEntrySetReservationExpirationInMinutesAction, InventoryEntrySetRestockableInDaysAction,
    InventoryEntrySetSafetyStockAction, InventoryEntrySetSupplyChannelAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['addQuantity' => InventoryEntryAddQuantityAction::class, 'changeQuantity' => InventoryEntryChangeQuantityAction::class, 'removeQuantity' => InventoryEntryRemoveQuantityAction::class, 'setCustomField' => InventoryEntrySetCustomFieldAction::class, 'setCustomType' => InventoryEntrySetCustomTypeAction::class, 'setExpectedDelivery' => InventoryEntrySetExpectedDeliveryAction::class, 'setInventoryLimits' => InventoryEntrySetInventoryLimitsAction::class, 'setKey' => InventoryEntrySetKeyAction::class, 'setReorderPoint' => InventoryEntrySetReorderPointAction::class, 'setReservationExpirationInMinutes' => InventoryEntrySetReservationExpirationInMinutesAction::class, 'setRestockableInDays' => InventoryEntrySetRestockableInDaysAction::class, 'setSafetyStock' => InventoryEntrySetSafetyStockAction::class, 'setSupplyChannel' => InventoryEntrySetSupplyChannelAction::class])]
    protected InventoryEntryAddQuantityAction|InventoryEntryChangeQuantityAction|InventoryEntryRemoveQuantityAction|InventoryEntrySetCustomFieldAction|InventoryEntrySetCustomTypeAction|InventoryEntrySetExpectedDeliveryAction|InventoryEntrySetInventoryLimitsAction|InventoryEntrySetKeyAction|InventoryEntrySetReorderPointAction|InventoryEntrySetReservationExpirationInMinutesAction|InventoryEntrySetRestockableInDaysAction|InventoryEntrySetSafetyStockAction|InventoryEntrySetSupplyChannelAction $type;
}
