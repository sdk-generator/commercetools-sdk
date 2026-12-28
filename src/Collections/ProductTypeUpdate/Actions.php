<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\ProductTypeUpdate;

use \CommercetoolsSDK\DTOs\{
    ProductTypeAddAttributeDefinitionAction, ProductTypeAddLocalizedEnumValueAction, ProductTypeAddPlainEnumValueAction,
    ProductTypeChangeAttributeConstraintAction, ProductTypeChangeAttributeNameAction,
    ProductTypeChangeAttributeOrderAction, ProductTypeChangeAttributeOrderByNameAction,
    ProductTypeChangeDescriptionAction, ProductTypeChangeEnumKeyAction, ProductTypeChangeInputHintAction,
    ProductTypeChangeIsSearchableAction, ProductTypeChangeLabelAction, ProductTypeChangeLocalizedEnumValueLabelAction,
    ProductTypeChangeLocalizedEnumValueOrderAction, ProductTypeChangeNameAction,
    ProductTypeChangePlainEnumValueLabelAction, ProductTypeChangePlainEnumValueOrderAction,
    ProductTypeRemoveAttributeDefinitionAction, ProductTypeRemoveEnumValuesAction, ProductTypeSetInputTipAction,
    ProductTypeSetKeyAction, ProductTypeSetSavedToLineItemAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['addAttributeDefinition' => ProductTypeAddAttributeDefinitionAction::class, 'addLocalizedEnumValue' => ProductTypeAddLocalizedEnumValueAction::class, 'addPlainEnumValue' => ProductTypeAddPlainEnumValueAction::class, 'changeAttributeConstraint' => ProductTypeChangeAttributeConstraintAction::class, 'changeAttributeName' => ProductTypeChangeAttributeNameAction::class, 'changeAttributeOrder' => ProductTypeChangeAttributeOrderAction::class, 'changeAttributeOrderByName' => ProductTypeChangeAttributeOrderByNameAction::class, 'changeDescription' => ProductTypeChangeDescriptionAction::class, 'changeEnumKey' => ProductTypeChangeEnumKeyAction::class, 'changeInputHint' => ProductTypeChangeInputHintAction::class, 'changeIsSearchable' => ProductTypeChangeIsSearchableAction::class, 'changeLabel' => ProductTypeChangeLabelAction::class, 'changeLocalizedEnumValueLabel' => ProductTypeChangeLocalizedEnumValueLabelAction::class, 'changeLocalizedEnumValueOrder' => ProductTypeChangeLocalizedEnumValueOrderAction::class, 'changeName' => ProductTypeChangeNameAction::class, 'changePlainEnumValueLabel' => ProductTypeChangePlainEnumValueLabelAction::class, 'changePlainEnumValueOrder' => ProductTypeChangePlainEnumValueOrderAction::class, 'removeAttributeDefinition' => ProductTypeRemoveAttributeDefinitionAction::class, 'removeEnumValues' => ProductTypeRemoveEnumValuesAction::class, 'setInputTip' => ProductTypeSetInputTipAction::class, 'setKey' => ProductTypeSetKeyAction::class, 'setSavedToLineItem' => ProductTypeSetSavedToLineItemAction::class])]
    protected ProductTypeAddAttributeDefinitionAction|ProductTypeAddLocalizedEnumValueAction|ProductTypeAddPlainEnumValueAction|ProductTypeChangeAttributeConstraintAction|ProductTypeChangeAttributeNameAction|ProductTypeChangeAttributeOrderAction|ProductTypeChangeAttributeOrderByNameAction|ProductTypeChangeDescriptionAction|ProductTypeChangeEnumKeyAction|ProductTypeChangeInputHintAction|ProductTypeChangeIsSearchableAction|ProductTypeChangeLabelAction|ProductTypeChangeLocalizedEnumValueLabelAction|ProductTypeChangeLocalizedEnumValueOrderAction|ProductTypeChangeNameAction|ProductTypeChangePlainEnumValueLabelAction|ProductTypeChangePlainEnumValueOrderAction|ProductTypeRemoveAttributeDefinitionAction|ProductTypeRemoveEnumValuesAction|ProductTypeSetInputTipAction|ProductTypeSetKeyAction|ProductTypeSetSavedToLineItemAction $type;
}
