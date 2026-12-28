<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\ProductDiscountUpdate;

use \CommercetoolsSDK\DTOs\{
    ProductDiscountChangeIsActiveAction, ProductDiscountChangeNameAction, ProductDiscountChangePredicateAction,
    ProductDiscountChangeSortOrderAction, ProductDiscountChangeValueAction, ProductDiscountSetDescriptionAction,
    ProductDiscountSetKeyAction, ProductDiscountSetValidFromAction, ProductDiscountSetValidFromAndUntilAction,
    ProductDiscountSetValidUntilAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['changeIsActive' => ProductDiscountChangeIsActiveAction::class, 'changeName' => ProductDiscountChangeNameAction::class, 'changePredicate' => ProductDiscountChangePredicateAction::class, 'changeSortOrder' => ProductDiscountChangeSortOrderAction::class, 'changeValue' => ProductDiscountChangeValueAction::class, 'setDescription' => ProductDiscountSetDescriptionAction::class, 'setKey' => ProductDiscountSetKeyAction::class, 'setValidFrom' => ProductDiscountSetValidFromAction::class, 'setValidFromAndUntil' => ProductDiscountSetValidFromAndUntilAction::class, 'setValidUntil' => ProductDiscountSetValidUntilAction::class])]
    protected ProductDiscountChangeIsActiveAction|ProductDiscountChangeNameAction|ProductDiscountChangePredicateAction|ProductDiscountChangeSortOrderAction|ProductDiscountChangeValueAction|ProductDiscountSetDescriptionAction|ProductDiscountSetKeyAction|ProductDiscountSetValidFromAction|ProductDiscountSetValidFromAndUntilAction|ProductDiscountSetValidUntilAction $type;
}
