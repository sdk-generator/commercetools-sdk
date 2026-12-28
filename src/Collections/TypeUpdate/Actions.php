<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\TypeUpdate;

use \CommercetoolsSDK\DTOs\{
    TypeAddEnumValueAction, TypeAddFieldDefinitionAction, TypeAddLocalizedEnumValueAction,
    TypeChangeEnumValueLabelAction, TypeChangeEnumValueOrderAction, TypeChangeFieldDefinitionLabelAction,
    TypeChangeFieldDefinitionOrderAction, TypeChangeInputHintAction, TypeChangeKeyAction, TypeChangeLabelAction,
    TypeChangeLocalizedEnumValueLabelAction, TypeChangeLocalizedEnumValueOrderAction, TypeChangeNameAction,
    TypeRemoveEnumValuesAction, TypeRemoveFieldDefinitionAction, TypeRemoveLocalizedEnumValuesAction,
    TypeSetDescriptionAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['addEnumValue' => TypeAddEnumValueAction::class, 'addFieldDefinition' => TypeAddFieldDefinitionAction::class, 'addLocalizedEnumValue' => TypeAddLocalizedEnumValueAction::class, 'changeEnumValueLabel' => TypeChangeEnumValueLabelAction::class, 'changeEnumValueOrder' => TypeChangeEnumValueOrderAction::class, 'changeFieldDefinitionLabel' => TypeChangeFieldDefinitionLabelAction::class, 'changeFieldDefinitionOrder' => TypeChangeFieldDefinitionOrderAction::class, 'changeInputHint' => TypeChangeInputHintAction::class, 'changeKey' => TypeChangeKeyAction::class, 'changeLabel' => TypeChangeLabelAction::class, 'changeLocalizedEnumValueLabel' => TypeChangeLocalizedEnumValueLabelAction::class, 'changeLocalizedEnumValueOrder' => TypeChangeLocalizedEnumValueOrderAction::class, 'changeName' => TypeChangeNameAction::class, 'removeEnumValues' => TypeRemoveEnumValuesAction::class, 'removeFieldDefinition' => TypeRemoveFieldDefinitionAction::class, 'removeLocalizedEnumValues' => TypeRemoveLocalizedEnumValuesAction::class, 'setDescription' => TypeSetDescriptionAction::class])]
    protected TypeAddEnumValueAction|TypeAddFieldDefinitionAction|TypeAddLocalizedEnumValueAction|TypeChangeEnumValueLabelAction|TypeChangeEnumValueOrderAction|TypeChangeFieldDefinitionLabelAction|TypeChangeFieldDefinitionOrderAction|TypeChangeInputHintAction|TypeChangeKeyAction|TypeChangeLabelAction|TypeChangeLocalizedEnumValueLabelAction|TypeChangeLocalizedEnumValueOrderAction|TypeChangeNameAction|TypeRemoveEnumValuesAction|TypeRemoveFieldDefinitionAction|TypeRemoveLocalizedEnumValuesAction|TypeSetDescriptionAction $type;
}
