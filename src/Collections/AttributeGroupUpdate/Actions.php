<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Collections\AttributeGroupUpdate;

use \CommercetoolsSDK\DTOs\{
    AttributeGroupAddAttributeAction, AttributeGroupChangeNameAction, AttributeGroupRemoveAttributeAction,
    AttributeGroupSetAttributesAction, AttributeGroupSetDescriptionAction, AttributeGroupSetKeyAction
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('action', ['addAttribute' => AttributeGroupAddAttributeAction::class, 'changeName' => AttributeGroupChangeNameAction::class, 'removeAttribute' => AttributeGroupRemoveAttributeAction::class, 'setAttributes' => AttributeGroupSetAttributesAction::class, 'setDescription' => AttributeGroupSetDescriptionAction::class, 'setKey' => AttributeGroupSetKeyAction::class])]
    protected AttributeGroupAddAttributeAction|AttributeGroupChangeNameAction|AttributeGroupRemoveAttributeAction|AttributeGroupSetAttributesAction|AttributeGroupSetDescriptionAction|AttributeGroupSetKeyAction $type;
}
