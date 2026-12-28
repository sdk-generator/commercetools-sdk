<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\StandalonePriceUpdate;

use \CommercetoolsSDK\DTOs\{
    StandalonePriceAddPriceTierAction, StandalonePriceChangeActiveAction, StandalonePriceChangeValueAction,
    StandalonePriceRemovePriceTierAction, StandalonePriceSetCustomFieldAction, StandalonePriceSetCustomTypeAction,
    StandalonePriceSetDiscountedPriceAction, StandalonePriceSetKeyAction, StandalonePriceSetPriceTiersAction,
    StandalonePriceSetValidFromAction, StandalonePriceSetValidFromAndUntilAction, StandalonePriceSetValidUntilAction
};
use \CommercetoolsSDK\DTOs\StandalonePriceUpdateAction\{Option13, Option14};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['addPriceTier' => StandalonePriceAddPriceTierAction::class, 'applyStagedChanges' => Option13::class, 'changeActive' => StandalonePriceChangeActiveAction::class, 'changeValue' => StandalonePriceChangeValueAction::class, 'removePriceTier' => StandalonePriceRemovePriceTierAction::class, 'removeStagedChanges' => Option14::class, 'setCustomField' => StandalonePriceSetCustomFieldAction::class, 'setCustomType' => StandalonePriceSetCustomTypeAction::class, 'setDiscountedPrice' => StandalonePriceSetDiscountedPriceAction::class, 'setKey' => StandalonePriceSetKeyAction::class, 'setPriceTiers' => StandalonePriceSetPriceTiersAction::class, 'setValidFrom' => StandalonePriceSetValidFromAction::class, 'setValidFromAndUntil' => StandalonePriceSetValidFromAndUntilAction::class, 'setValidUntil' => StandalonePriceSetValidUntilAction::class])]
    protected StandalonePriceAddPriceTierAction|StandalonePriceChangeActiveAction|StandalonePriceChangeValueAction|StandalonePriceRemovePriceTierAction|StandalonePriceSetCustomFieldAction|StandalonePriceSetCustomTypeAction|StandalonePriceSetDiscountedPriceAction|StandalonePriceSetKeyAction|StandalonePriceSetPriceTiersAction|StandalonePriceSetValidFromAction|StandalonePriceSetValidFromAndUntilAction|StandalonePriceSetValidUntilAction|Option13|Option14 $type;
}
