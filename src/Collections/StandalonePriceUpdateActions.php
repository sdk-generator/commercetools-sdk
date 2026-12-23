<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections;

use \CommercetoolsSDK\DTO\{
    StandalonePriceAddPriceTierAction, StandalonePriceApplyStagedChangesAction, StandalonePriceChangeActiveAction,
    StandalonePriceChangeValueAction, StandalonePriceRemovePriceTierAction, StandalonePriceRemoveStagedChangesAction,
    StandalonePriceSetCustomFieldAction, StandalonePriceSetCustomTypeAction, StandalonePriceSetDiscountedPriceAction,
    StandalonePriceSetKeyAction, StandalonePriceSetPriceTiersAction, StandalonePriceSetValidFromAction,
    StandalonePriceSetValidFromAndUntilAction, StandalonePriceSetValidUntilAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class StandalonePriceUpdateActions extends TypedCollection
{
    #[Discriminator('action', ['addPriceTier' => StandalonePriceAddPriceTierAction::class, 'applyStagedChanges' => StandalonePriceApplyStagedChangesAction::class, 'changeActive' => StandalonePriceChangeActiveAction::class, 'changeValue' => StandalonePriceChangeValueAction::class, 'removePriceTier' => StandalonePriceRemovePriceTierAction::class, 'removeStagedChanges' => StandalonePriceRemoveStagedChangesAction::class, 'setCustomField' => StandalonePriceSetCustomFieldAction::class, 'setCustomType' => StandalonePriceSetCustomTypeAction::class, 'setDiscountedPrice' => StandalonePriceSetDiscountedPriceAction::class, 'setKey' => StandalonePriceSetKeyAction::class, 'setPriceTiers' => StandalonePriceSetPriceTiersAction::class, 'setValidFrom' => StandalonePriceSetValidFromAction::class, 'setValidFromAndUntil' => StandalonePriceSetValidFromAndUntilAction::class, 'setValidUntil' => StandalonePriceSetValidUntilAction::class])]
    protected StandalonePriceAddPriceTierAction|StandalonePriceChangeActiveAction|StandalonePriceChangeValueAction|StandalonePriceRemovePriceTierAction|StandalonePriceSetCustomFieldAction|StandalonePriceSetCustomTypeAction|StandalonePriceSetDiscountedPriceAction|StandalonePriceSetKeyAction|StandalonePriceSetPriceTiersAction|StandalonePriceSetValidFromAction|StandalonePriceSetValidFromAndUntilAction|StandalonePriceSetValidUntilAction|StandalonePriceApplyStagedChangesAction|StandalonePriceRemoveStagedChangesAction $type;
}
