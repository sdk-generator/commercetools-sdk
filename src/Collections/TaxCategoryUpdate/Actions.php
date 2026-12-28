<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\TaxCategoryUpdate;

use \CommercetoolsSDK\DTOs\{
    TaxCategoryAddTaxRateAction, TaxCategoryChangeNameAction, TaxCategoryRemoveTaxRateAction,
    TaxCategoryReplaceTaxRateAction, TaxCategorySetDescriptionAction, TaxCategorySetKeyAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['addTaxRate' => TaxCategoryAddTaxRateAction::class, 'changeName' => TaxCategoryChangeNameAction::class, 'removeTaxRate' => TaxCategoryRemoveTaxRateAction::class, 'replaceTaxRate' => TaxCategoryReplaceTaxRateAction::class, 'setDescription' => TaxCategorySetDescriptionAction::class, 'setKey' => TaxCategorySetKeyAction::class])]
    protected TaxCategoryAddTaxRateAction|TaxCategoryChangeNameAction|TaxCategoryRemoveTaxRateAction|TaxCategoryReplaceTaxRateAction|TaxCategorySetDescriptionAction|TaxCategorySetKeyAction $type;
}
