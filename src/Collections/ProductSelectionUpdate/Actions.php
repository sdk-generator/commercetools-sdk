<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\ProductSelectionUpdate;

use \CommercetoolsSDK\DTOs\{
    ProductSelectionAddProductAction, ProductSelectionChangeNameAction, ProductSelectionExcludeProductAction,
    ProductSelectionRemoveProductAction, ProductSelectionSetCustomFieldAction, ProductSelectionSetCustomTypeAction,
    ProductSelectionSetKeyAction, ProductSelectionSetVariantExclusionAction, ProductSelectionSetVariantSelectionAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['addProduct' => ProductSelectionAddProductAction::class, 'changeName' => ProductSelectionChangeNameAction::class, 'excludeProduct' => ProductSelectionExcludeProductAction::class, 'removeProduct' => ProductSelectionRemoveProductAction::class, 'setCustomField' => ProductSelectionSetCustomFieldAction::class, 'setCustomType' => ProductSelectionSetCustomTypeAction::class, 'setKey' => ProductSelectionSetKeyAction::class, 'setVariantExclusion' => ProductSelectionSetVariantExclusionAction::class, 'setVariantSelection' => ProductSelectionSetVariantSelectionAction::class])]
    protected ProductSelectionAddProductAction|ProductSelectionChangeNameAction|ProductSelectionExcludeProductAction|ProductSelectionRemoveProductAction|ProductSelectionSetCustomFieldAction|ProductSelectionSetCustomTypeAction|ProductSelectionSetKeyAction|ProductSelectionSetVariantExclusionAction|ProductSelectionSetVariantSelectionAction $type;
}
