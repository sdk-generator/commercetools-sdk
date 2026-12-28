<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\DiscountGroupUpdate;

use \CommercetoolsSDK\DTOs\{
    DiscountGroupSetDescriptionAction, DiscountGroupSetIsActiveAction, DiscountGroupSetKeyAction,
    DiscountGroupSetNameAction, DiscountGroupSetSortOrderAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['setDescription' => DiscountGroupSetDescriptionAction::class, 'setIsActive' => DiscountGroupSetIsActiveAction::class, 'setKey' => DiscountGroupSetKeyAction::class, 'setName' => DiscountGroupSetNameAction::class, 'setSortOrder' => DiscountGroupSetSortOrderAction::class])]
    protected DiscountGroupSetDescriptionAction|DiscountGroupSetIsActiveAction|DiscountGroupSetKeyAction|DiscountGroupSetNameAction|DiscountGroupSetSortOrderAction $type;
}
